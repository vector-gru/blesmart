<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendNewProductPushJob;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSize;
use App\Models\User;
use App\Notifications\NewProductNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::withCount(['images', 'sizes'])
            ->with(['images', 'category'])
            ->latest('item_register');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sq) use ($q) {
                $sq->where('item_name', 'like', "%{$q}%")
                   ->orWhere('item_brand', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category')) {
            $col = match ($request->category) {
                'top_sale'      => 'is_top_sale',
                'special_price' => 'is_special_price',
                'new_arrival'   => 'is_new_arrival',
                'fairly_used'   => 'is_fairly_used',
                default         => null,
            };
            if ($col) {
                $query->where($col, true);
            }
        }

        $products = $query->paginate(20)->withQueryString();

        $categories = \App\Models\ProductCategory::ordered()->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $product = null;
        DB::transaction(function () use ($request, $validated, &$product) {
            $product = Product::create($validated);
            $this->handleImageUploads($request, $product->item_id);
            $this->handleSizes($request, $product->item_id);
        });

        // Notify all active users (in-app database notification)
        $users = User::where('is_active', true)->get();
        if ($users->isNotEmpty()) {
            Notification::send($users, new NewProductNotification($product));
        }

        // Fan-out Web Push to all subscribers (registered + anonymous)
        // Uses the database queue so it doesn't block the admin's save action.
        $primaryImage = $product->images->where('is_primary', true)->first()
                     ?? $product->images->first();

        SendNewProductPushJob::dispatch(
            title:    '🛒 New Arrival on Blesmart!',
            body:     $product->item_name . ' — ' . $product->formatted_price,
            url:      route('product.show', $product->item_id),
            imageUrl: $primaryImage?->url,
            icon:     asset('assets/blLogo3.png'),
        );

        return redirect()->route('admin.products.index')
                         ->with('message', 'Product added successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'sizes']);
        $categories    = \App\Models\ProductCategory::ordered()->get();
        // Pre-compute for the JS boost preview — keeps DB queries out of Blade templates
        $ratingRealSum = DB::table('product_ratings')
            ->where('item_id', $product->item_id)
            ->sum('rating');

        return view('admin.products.edit', compact('product', 'categories', 'ratingRealSum'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product->item_id);

        DB::transaction(function () use ($request, $product, $validated) {
            $product->update($validated);

            $this->handleImageUploads($request, $product->item_id);

            // Replace sizes on update
            if ($request->has('sizes')) {
                ProductSize::where('item_id', $product->item_id)->delete();
                $this->handleSizes($request, $product->item_id);
            }

            // Recompute inside the transaction so boost fields and rating_average
            // are always consistent — a process kill can no longer leave them out of sync
            $product->refresh()->recomputeRating();
        });

        return redirect()->route('admin.products.index')
                         ->with('message', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        DB::transaction(function () use ($product) {
            // Delete image files from storage
            foreach ($product->images as $image) {
                $this->deleteImageFile($image);
            }

            $product->delete(); // cascades to images, sizes
        });

        return redirect()->route('admin.products.index')
                         ->with('message', 'Product deleted successfully.');
    }

    public function setPrimaryImage(Product $product, ProductImage $image): \Illuminate\Http\JsonResponse
    {
        abort_if($image->item_id !== $product->item_id, 403);

        DB::transaction(function () use ($product, $image) {
            ProductImage::where('item_id', $product->item_id)->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });

        return response()->json(['success' => true, 'image_id' => $image->id]);
    }

    public function updateStock(Request $request, Product $product): \Illuminate\Http\JsonResponse
    {
        $request->validate(['stock_quantity' => ['required', 'integer', 'min:0']]);

        $product->update(['stock_quantity' => $request->stock_quantity]);

        return response()->json([
            'success'        => true,
            'stock_quantity' => $product->stock_quantity,
        ]);
    }

    public function deleteImage(Product $product, ProductImage $image): \Illuminate\Http\JsonResponse
    {
        // Verify the image belongs to this product (IDOR guard)
        abort_if($image->item_id !== $product->item_id, 403, 'Image does not belong to this product.');

        $this->deleteImageFile($image);
        $image->delete();

        return response()->json(['success' => true]);
    }

    public function deleteSize(Product $product, ProductSize $size): \Illuminate\Http\JsonResponse
    {
        // Verify the size belongs to this product (IDOR guard)
        abort_if($size->item_id !== $product->item_id, 403, 'Size does not belong to this product.');

        $size->delete();

        return response()->json(['success' => true]);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'item_name'           => ['required', 'string', 'max:255'],
            'item_brand'          => ['required', 'string', 'max:255'],
            'item_price'          => ['required', 'numeric', 'min:0'],
            'old_price'           => ['nullable', 'numeric', 'min:0'],
            'currency'            => ['required', 'in:XAF,USD'],
            'item_description'    => ['required', 'string'],
            'stock_quantity'      => ['required', 'integer', 'min:0'],
            'is_top_sale'         => ['boolean'],
            'is_special_price'    => ['boolean'],
            'is_new_arrival'      => ['boolean'],
            'is_fairly_used'      => ['boolean'],
            'product_images'      => ['nullable', 'array'],
            'product_images.*'    => ['image', 'mimes:jpeg,jpg,png,gif,webp', 'max:5120'],
            'category_id'         => ['nullable', 'integer', 'exists:product_categories,id'],
            // Admin rating boost
            'admin_rating_score'  => ['nullable', 'numeric', 'min:0', 'max:5'],
            'admin_rating_weight' => ['nullable', 'integer', 'min:0', 'max:9999'],
            // Stock & custom-clearance flags
            'is_out_of_stock'     => ['nullable', 'boolean'],
            'is_custom_cleared'   => ['nullable', 'boolean'],
            // Per-product policy badge visibility
            'policy_replacement'  => ['nullable', 'boolean'],
            'policy_delivery'     => ['nullable', 'boolean'],
            'policy_quality'      => ['nullable', 'boolean'],
        ]);
    }

    private function handleImageUploads(Request $request, int $productId): void
    {
        if (! $request->hasFile('product_images')) {
            return;
        }

        $isPrimarySet = ProductImage::where('item_id', $productId)
            ->where('is_primary', true)
            ->exists();

        foreach ($request->file('product_images') as $index => $file) {
            if (! $file->isValid()) {
                continue;
            }

            $path = $file->store('products', 'public');

            ProductImage::create([
                'item_id'    => $productId,
                'image_path' => $path,
                'image_name' => $file->getClientOriginalName(),
                'is_primary' => (! $isPrimarySet && $index === 0),
                'sort_order' => $index,
            ]);

            // After the first upload, treat subsequent ones as non-primary
            $isPrimarySet = true;
        }
    }

    private function handleSizes(Request $request, int $productId): void
    {
        if (! $request->has('sizes')) {
            return;
        }

        foreach ($request->sizes as $index => $size) {
            if (! empty($size['name']) && ! empty($size['value'])) {
                ProductSize::create([
                    'item_id'    => $productId,
                    'size_name'  => $size['name'],
                    'size_value' => $size['value'],
                    'sort_order' => $index,
                ]);
            }
        }
    }

    private function deleteImageFile(ProductImage $image): void
    {
        if (str_starts_with($image->image_path, 'assets/')) {
            // Legacy path: guard against directory traversal before calling unlink()
            $resolved = realpath(public_path($image->image_path));
            $allowed  = realpath(public_path('assets'));

            if ($resolved && $allowed && str_starts_with($resolved, $allowed)) {
                unlink($resolved);
            }
        } else {
            Storage::disk('public')->delete($image->image_path);
        }
    }
}
