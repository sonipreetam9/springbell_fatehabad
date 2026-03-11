<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReviewModel;

class AdminReviewController extends Controller
{

    public function AdminReview()
    {
        $reviews = ReviewModel::all();
        return view('admin.add_review', compact('reviews'));
    }

    public function AdminReviewCreate(Request $request)
    {
        // Validate the input
        $request->validate([
            'name' => 'required|string|max:255',
            'review' => 'required|string',
        ]);
        // Save to database
        $review = new ReviewModel();
        $review->name = $request->name;
        $review->review = $request->review;
        $review->save();
        // Redirect with success message
        return redirect()->back()->with('success', 'Review content created successfully!');
    }

    public function AdminReviewEdit($id)
    {
        $review = ReviewModel::findOrFail($id);
        return view('admin.edit_review', compact('review'));
    }
    public function AdminReviewUpdate(Request $request, $id)
    {
        $review = ReviewModel::findOrFail($id);
        $review->name = $request->name;
        $review->review = $request->review;
        $review->save();

        // Redirect with success message
        return redirect()->route('admin.review.index')->with('success', 'Review updated successfully!');
    }

    public function AdminReviewDelete($id)
    {
        $review = ReviewModel::findOrFail($id);
        $review->delete();
        // Redirect with success message
        return redirect()->back()->with('success', 'Review deleted successfully!');
    }

}
