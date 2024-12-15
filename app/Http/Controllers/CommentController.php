<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Recipe;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // -------------- Mange Comment Admin ------------------

    // Display all comments
    public function manageComments(Request $request)
    {
        $search_status = $request->query('status', '');

        $comments = Comment::when($search_status, function ($query, $status) {
            return $query->where('comment_status', $status);
        })->get();

        return view('admin.manage-comments', compact('comments', 'search_status'));
    }

    // Update status for the comments
    public function updateComments(Request $request, $id)
    {
        $comments = Comment::findOrFail($id);

        $comments->comment_status = $request->input('status');
        $comments->save();

        return redirect()->back()->with('success', 'Comment updated successfully.');
    }

    // -------------- Mange Comment User ------------------

    public function saveComment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        if (!auth()->check()) {
            return redirect()->back()->with('error', 'You need to be logged in to post a comment.');
        }

        $recipe = Recipe::findOrFail($id);

        $recipe->comments()->create([
            'user_id' => auth()->id(),
            'comment' => $request->comment,
            'rating' => $request->rating, // Save the rating
        ]);

        return redirect()->back()->with('success', 'Comment and rating posted successfully!');
    }
}
