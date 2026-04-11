<?php

namespace App\Services;

use App\Models\User\UserMessage;

class TelegramLogger
{
    public function userMessage(int $chatId, ?int $userId, string $text): void
    {
        UserMessage::create([
            'chat_id' => $chatId,
            'user_id' => $userId,
            'type' => 'user',
            'message' => $text
        ]);
    }

    public function botMessage(int $chatId, string $text): void
    {
        UserMessage::create([
            'chat_id' => $chatId,
            'type' => 'bot',
            'message' => $text
        ]);
    }
}
