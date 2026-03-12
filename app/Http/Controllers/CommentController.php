<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::all();
        return view('comments.index', compact('comments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'comment' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);
    
        // Simpan komentar ke database
        $comment = new Comment();
        $comment->name = $validated['name'];
        $comment->comment = $validated['comment'];
        $comment->rating = $validated['rating'];
        $comment->save();
    
        // Tentukan balasan berdasarkan rating
        $reply = $validated['rating'] > 3
            ? 'Terimakasih atas ulasan Anda.'
            : 'Maaf atas ketidaknyamanan Anda, kami akan berusaha lebih baik lagi.';
    
        return redirect()->back()->with('success', $reply);
    }
}
