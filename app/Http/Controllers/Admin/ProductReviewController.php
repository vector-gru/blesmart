<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductReviewController extends Controller
{
    public function index(Request $request): View
    {
        $query = ProductReview::with(['user', 'product'])
            ->latest();

        // Status filter tab
        $status = $request->get('status', 'pending');
        if ($status === 'pending') {
            $query->pending();
        } elseif ($status === 'approved') {
            $query->approved();
        }
        // 'all' → no additional scope

        $reviews        = $query->paginate(20)->withQueryString();
        $pendingCount   = ProductReview::pending()->count();

        return view('admin.reviews.index', compact('reviews', 'status', 'pendingCount'));
    }

    public function approve(ProductReview $review): JsonResponse
    {
        $review->update(['is_approved' => true]);

        return response()->json(['is_approved' => true]);
    }

    public function destroy(ProductReview $review): RedirectResponse
    {
        $review->delete();

        return back()->with('message', 'Review deleted.');
    }
}
