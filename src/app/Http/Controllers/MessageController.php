<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Conversation;

use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request, Conversation $conversation)
    {

        $request->validate([
            'body' => 'nullable|string',
            'type' => 'required|in:text,image,file',
        ]);

        $message = $conversation->messages()->create([
            'user_id' => $request->user()->id,
            'body' => $request->body,
            'type' => $request->type,
        ]);
        event(new MessageSent($message));



        // ⚡ Event (broadcast) keyin qo‘shamiz (real-time uchun)

        return back();
    }
}
