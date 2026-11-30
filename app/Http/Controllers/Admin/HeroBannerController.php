<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroBanner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HeroBannerController extends Controller
{
    public function index(): View
    {
        return view('admin.hero-banners.index', [
            'banners' => HeroBanner::orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.hero-banners.edit', ['banner' => new HeroBanner]);
    }

    public function store(Request $request): RedirectResponse
    {
        $banner = HeroBanner::create($this->validated($request));
        $this->handleImage($request, $banner);

        return redirect()->route('admin.hero-banners.index')->with('message', 'Hero banner added.');
    }

    public function edit(HeroBanner $heroBanner): View
    {
        return view('admin.hero-banners.edit', ['banner' => $heroBanner]);
    }

    public function update(Request $request, HeroBanner $heroBanner): RedirectResponse
    {
        $heroBanner->update($this->validated($request));
        $this->handleImage($request, $heroBanner);

        return redirect()->route('admin.hero-banners.index')->with('message', 'Hero banner updated.');
    }

    public function destroy(HeroBanner $heroBanner): RedirectResponse
    {
        if ($heroBanner->image_path) {
            Storage::disk('public')->delete($heroBanner->image_path);
        }
        $heroBanner->delete();

        return back()->with('message', 'Hero banner deleted.');
    }

    public function toggleActive(HeroBanner $heroBanner): JsonResponse
    {
        $heroBanner->update(['is_active' => ! $heroBanner->is_active]);

        return response()->json(['is_active' => $heroBanner->is_active]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'label'       => ['nullable', 'string', 'max:100'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cta_text'    => ['required', 'string', 'max:100'],
            'link_type'   => ['required', 'in:tag,cat,shop,url'],
            'link_value'  => [
                'nullable', 'string', 'max:255',
                Rule::when(fn ($r) => $r->link_type === 'url', ['url']),
            ],
            'bg_from'     => ['required', 'string', 'size:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'bg_to'       => ['required', 'string', 'size:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'theme'       => ['required', 'in:light,dark'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],
            'is_active'   => ['boolean'],
        ]);
    }

    private function handleImage(Request $request, HeroBanner $banner): void
    {
        if (! $request->hasFile('image')) {
            return;
        }
        $request->validate(['image' => ['image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120']]);
        if ($banner->image_path) {
            Storage::disk('public')->delete($banner->image_path);
        }
        $banner->update(['image_path' => $request->file('image')->store('hero-banners', 'public')]);
    }
}
