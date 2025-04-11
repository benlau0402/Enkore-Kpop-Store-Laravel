<?php

namespace App\Http\Controllers;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $productId)
    {
        $request->validate([
            'rate' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        $existingReview = Review::where('user_id', auth()->id())
                                ->where('product_id', $productId)
                                ->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'You have already submitted a review for this product.');
        }

        Review::create([
            'rate' => $request->rate,
            'review' => $request->review,
            'user_id' => auth()->id(),
            'product_id' => $productId,
        ]);

        return redirect()->back()->with('success', 'Review submitted!');
    }

    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        // Make sure the logged-in user owns this review
        if ($review->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'rate' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        $review->update([
            'rate' => $request->rate,
            'review' => $request->review,
        ]);

        return back()->with('success', 'Your review has been updated.');
    }

}
