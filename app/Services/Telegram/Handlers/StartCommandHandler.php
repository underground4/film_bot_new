<?php

namespace App\Services\Telegram\Handlers;

class StartCommandHandler extends BaseCommandHandler
{
    public function handle(int $chatId, int $userId, string $text, array $update): void
    {
        $userName = $update['message']['from']['first_name'] ?? 'гость';

        $message = "🌟 Привет, {$userName}! 🌟\n\n";
        $message .= "Я бот, который поможет вам с:\n";
        $message .= "📦 Просмотр товаров\n";
        $message .= "🛒 Оформление заказов\n";
        $message .= "📞 Связь с поддержкой\n\n";
        $message .= "Используйте /help для списка команд";

        $keyboard = [
            'keyboard' => [
                ['📦 Каталог', '🛒 Корзина'],
                ['📞 Контакты', '❓ Помощь']
            ],
            'resize_keyboard' => true
        ];

        $this->sendMessage($chatId, $message, $keyboard);
    }
}
