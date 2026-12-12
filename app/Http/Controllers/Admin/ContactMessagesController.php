<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactMessagesController extends Controller
{
    public function index(): View
    {
        $messages = Message::query()
            ->with('user')
            ->latest()
            ->get();

        return view('admin.messages.messagelist', [
            'messages' => $messages,
        ]);
    }

    public function show(Message $message): View
    {
        $message->load('user');

        if ($message->status === 'New') {
            $message->update(['status' => 'Read']);
        }

        return view('admin.messages.messageshow', [
            'contactMessage' => $message->fresh('user'),
            'statuses' => Message::STATUSES,
        ]);
    }

    public function answer(Message $message): View
    {
        $message->load('user');

        return view('admin.messages.messageanswer', [
            'contactMessage' => $message,
            'statuses' => Message::STATUSES,
        ]);
    }

    public function update(Request $request, Message $message): RedirectResponse
    {
        $validated = $request->validate([
            'answer' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'string', Rule::in(Message::STATUSES)],
        ]);

        $message->update([
            'answer' => $validated['answer'],
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.messages.show', $message)
            ->with('success', 'Answer saved.');
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Message deleted.');
    }
}
