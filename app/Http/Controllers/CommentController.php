<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'productId' => 'required|exists:Product,id',
            'comment' => 'required|string|min:3|max:1000'
        ]);

        $comment = Comment::create([
            'userId' => Auth::id(),
            'productId' => $request->productId,
            'comment' => $request->comment
        ]);

        return redirect()->back()->with('success', 'Yorumunuz başarıyla eklendi.');
    }

    public function adminReply(Request $request, Comment $comment)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Bu işlem için yetkiniz yok.');
        }

        $request->validate([
            'adminReply' => 'required|string|min:3|max:1000'
        ]);

        $comment->update([
            'adminReply' => $request->adminReply,
            'reply_date' => now()
        ]);

        return redirect()->back()->with('success', 'Admin yanıtı başarıyla eklendi.');
    }
} 