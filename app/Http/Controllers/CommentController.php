<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Movie;

class CommentController extends Controller
{
    public function store(Request $request, $id) {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        Comment::create([
            'user_id' => auth()->id(),
            'movie_id' => $id,
            'comment' => $request->comment
        ]);

        return back()->with('success', 'មតិរបស់អ្នកត្រូវបានដាក់បញ្ចូល!');
    }

    // មុខងារលុប Comment (សម្រាប់ម្ចាស់ Comment ឬ Admin)
    public function destroy($id) {
        $comment = Comment::findOrFail($id);

        // ឆែកមើលថា តើអ្នកលុបជាម្ចាស់ Comment ឬជា Admin?
        if (auth()->id() == $comment->user_id || auth()->user()->is_admin == 1) {
            $comment->delete();
            return back()->with('success', 'លុប Comment ជោគជ័យ!');
        }

        return back()->with('error', 'អ្នកគ្មានសិទ្ធិលុបទេ!');
    }
}