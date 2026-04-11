<?php

namespace App\Services\Telegram\Handlers;

class StartCommandHandler extends BaseCommandHandler
{
    public function handle(int $chatId, int $userId, string $text, array $update): void
    {
        $userName = $update['message']['from']['first_name'] ?? 'гость';

        $message = "🌟 Привет, {$userName}! 🌟\n\n";
        $message .= "Я бот, который поможет вам с поиском фильмов и сериалов:\n";
        $message .= "Используйте /help для списка команд";

        $keyboard = [
            'keyboard' => [
                ['❓ Помощь']
            ],
            'resize_keyboard' => true
        ];

        $this->sendMessage($chatId, $message, $keyboard);
    }
}
