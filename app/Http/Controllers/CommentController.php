<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate
        $request->validate([
            'listing_id' => 'required|exists:listings,id',
            'content' => 'required|string|min:3',
        ]);

        // 2. Save
        $comment = new Comment();
        $comment->listing_id = $request->listing_id;
        $comment->user_id = auth()->id();
        $comment->content = $request->content;
        $comment->save();

        // 3. THE FIX: Check if the request is AJAX/JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment posted successfully!',
                'comment' => $comment
            ]);
        }

        return back()->with('success', 'Comment posted!');
    }

    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment);

        $request->validate([
            'content' => 'required|string|min:3|max:1000',
        ]);

        $comment->update([
            'content' => $request->content,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment updated successfully!'
            ]);
        }

        return back()->with('success', 'Comment updated successfully!');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $listing = $comment->listing;
        $comment->delete();

        // Update listing comments count
        if ($listing) {
            $listing->decrement('comments_count');
        }

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment deleted successfully!'
            ]);
        }

        return back()->with('success', 'Comment deleted successfully!');
    }
}
