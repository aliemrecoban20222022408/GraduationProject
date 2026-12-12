<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCommentsController extends Controller
{
    public function index(): View
    {
        $comments = Comment::query()
            ->with('user')
            ->latest()
            ->get();

        return view('admin.comments.commentlist', [
            'comments' => $comments,
        ]);
    }

    public function show(Comment $comment): View
    {
        $comment->load(['user', 'product']);

        return view('admin.comments.commentdetail', [
            'comment' => $comment,
            'statuses' => Comment::STATUSES,
        ]);
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Comment::STATUSES)],
        ]);

        $comment->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.comments.show', $comment)
            ->with('success', 'Admin note updated.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'Comment deleted.');
    }
}
