<?php

namespace App\Http\Controllers;

use App\Http\Requests\Contact\StoreMessageRequest;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    /**
     * Save a message sent from the public contact form.
     */
    public function store(StoreMessageRequest $request): RedirectResponse
    {
        Message::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Thanks! Your message was sent.']);

        return back();
    }

    /**
     * Show the owner's private inbox.
     */
    public function index(): Response
    {
        return Inertia::render('inbox/Index', [
            'messages' => Message::latest()->get(),
            'unreadCount' => Message::whereNull('read_at')->count(),
        ]);
    }

    /**
     * Mark a message as read.
     */
    public function markAsRead(Message $message): RedirectResponse
    {
        if ($message->read_at === null) {
            $message->forceFill(['read_at' => now()])->save();
        }

        return to_route('inbox.index');
    }
}
