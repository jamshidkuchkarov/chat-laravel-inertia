<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ChatController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $conversations = Conversation::with([
            'users:id,name',
            'messages.user:id,name'
        ])
            ->whereHas('users', fn($q) => $q->where('user_id', $user->id))
            ->get()
            ->map(function ($conv) {
                // faqat oxirgi 20 ta xabarni yuboramiz (private yoki group farqi yo‘q)
                $conv->messages = $conv->messages->sortBy('id')->take(-20)->values();
                return $conv;
            });

        return Inertia::render('Chat/Index', [
            'conversations' => $conversations,
            'auth' => [
                'user' => $user->only('id','name'),
            ]
        ]);
    }


    public function show(Request $request, Conversation $conversation)
    {

        $messages = $conversation->messages()
            ->with('user:id,name')
            ->latest()
            ->take(20)
            ->get()
            ->reverse()
            ->values();

        return Inertia::render('Chat/Show', [
            'conversation' => $conversation->load('users:id,name'),
            'messages' => $messages,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'type' => 'required|in:private,group',
            'name' => 'nullable|string'
        ]);

        $conversation = Conversation::create([
            'type' => $request->type,
            'name' => $request->name,
            'created_by' => $request->user()->id,
        ]);

        $conversation->users()->attach(array_merge($request->user_ids, [$request->user()->id]));

        return redirect()->route('chat.show', $conversation->id);
    }
}
