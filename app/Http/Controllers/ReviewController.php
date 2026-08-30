<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $productId)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $product = Product::findOrFail($productId);

        $existingReview = Review::where('user_id', auth()->id())
                                ->where('product_id', $productId)
                                ->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'You have already reviewed this product!');
        }

        Review::create([
            'user_id'    => auth()->id(),
            'product_id' => $productId,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
            'approved'   => true,
        ]);

        return redirect()->back()->with('success', 'Your review has been submitted! ⭐');
    }

    public function destroy($reviewId)
    {
        $review = Review::where('user_id', auth()->id())->findOrFail($reviewId);
        $review->delete();

        return redirect()->back()->with('success', 'Review deleted 🗑️');
    }

    public function adminIndex()
    {
        $reviews = Review::with(['user', 'product'])->latest()->get();
        return view('admin.view_reviews', compact('reviews'));
    }

    public function toggleApproval($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['approved' => !$review->approved]);

        return redirect()->back()->with('success', 'Review status updated ✅');
    }

    public function adminDelete($id)
    {
        Review::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Review deleted 🗑️');
    }
}
