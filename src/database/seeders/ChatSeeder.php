<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ChatSeeder extends Seeder
{
    public function run(): void
    {
        // 🔹 5 ta test user
        $users = collect([
            ['name' => 'Jamshid', 'email' => 'jamshid@example.com'],
            ['name' => 'Ali', 'email' => 'ali@example.com'],
            ['name' => 'Vali', 'email' => 'vali@example.com'],
            ['name' => 'Aziza', 'email' => 'aziza@example.com'],
            ['name' => 'Dilshod', 'email' => 'dilshod@example.com'],
        ])->map(fn($u) => User::firstOrCreate(
            ['email' => $u['email']],
            ['name' => $u['name'], 'password' => Hash::make('password')]
        ));

        // 🔹 1:1 private conversation (Jamshid va Ali)
        $conv1 = Conversation::create([
            'type' => 'private',
            'created_by' => $users[0]->id,
        ]);
        $conv1->users()->attach([$users[0]->id, $users[1]->id]);

        // 🔹 Group conversation (3 ta user bilan)
        $conv2 = Conversation::create([
            'type' => 'group',
            'name' => 'Laravel Devs',
            'created_by' => $users[0]->id,
        ]);
        $conv2->users()->attach([$users[0]->id, $users[1]->id, $users[2]->id]);

        // 🔹 Xabarlar (private chatga)
        Message::create([
            'conversation_id' => $conv1->id,
            'user_id' => $users[0]->id,
            'body' => 'Salom Ali!',
            'type' => 'text',
        ]);

        Message::create([
            'conversation_id' => $conv1->id,
            'user_id' => $users[1]->id,
            'body' => 'Salom Jamshid! Qalaysan?',
            'type' => 'text',
        ]);

        // 🔹 Xabarlar (group chatga)
        Message::create([
            'conversation_id' => $conv2->id,
            'user_id' => $users[2]->id,
            'body' => 'Assalomu alaykum devlar!',
            'type' => 'text',
        ]);

        Message::create([
            'conversation_id' => $conv2->id,
            'user_id' => $users[0]->id,
            'body' => 'Wa alaykum salom, hush kelibsiz!',
            'type' => 'text',
        ]);
    }
}
