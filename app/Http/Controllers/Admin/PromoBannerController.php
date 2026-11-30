<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoBanner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PromoBannerController extends Controller
{
    public function index(): View
    {
        $banners = PromoBanner::orderBy('sort_order')->get();

        return view('admin.promo-banners.index', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.promo-banners.edit', ['banner' => new PromoBanner]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        $banner = PromoBanner::create($validated);
        $this->handleImage($request, $banner);

        return redirect()->route('admin.promo-banners.index')
                         ->with('message', 'Banner added.');
    }

    public function edit(PromoBanner $promoBanner): View
    {
        return view('admin.promo-banners.edit', ['banner' => $promoBanner]);
    }

    public function update(Request $request, PromoBanner $promoBanner): RedirectResponse
    {
        $validated = $this->validated($request);
        $promoBanner->update($validated);
        $this->handleImage($request, $promoBanner);

        return redirect()->route('admin.promo-banners.index')
                         ->with('message', 'Banner updated.');
    }

    public function destroy(PromoBanner $promoBanner): RedirectResponse
    {
        if ($promoBanner->image_path) {
            Storage::disk('public')->delete($promoBanner->image_path);
        }
        $promoBanner->delete();

        return back()->with('message', 'Banner deleted.');
    }

    public function toggleActive(PromoBanner $promoBanner): JsonResponse
    {
        $promoBanner->update(['is_active' => ! $promoBanner->is_active]);

        return response()->json(['is_active' => $promoBanner->is_active]);
    }

    // ── Helpers ──────────────────────────────────────────────────────────

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'subtitle'   => ['nullable', 'string', 'max:255'],
            'cta_text'   => ['required', 'string', 'max:100'],
            'link_type'  => ['required', 'in:tag,cat,shop,url'],
            'link_value' => [
                'nullable', 'string', 'max:255',
                Rule::when(fn ($r) => $r->link_type === 'url', ['url']),
            ],
            'bg_from'    => ['required', 'string', 'size:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'bg_to'      => ['required', 'string', 'size:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active'  => ['boolean'],
        ]);
    }

    private function handleImage(Request $request, PromoBanner $banner): void
    {
        if (! $request->hasFile('image')) {
            return;
        }
        $request->validate(['image' => ['image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120']]);

        // Delete old image if replacing
        if ($banner->image_path) {
            Storage::disk('public')->delete($banner->image_path);
        }

        $banner->update(['image_path' => $request->file('image')->store('banners', 'public')]);
    }
}
