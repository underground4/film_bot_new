<?php

namespace App\Services\Telegram\Handlers;

class HelpCommandHandler extends BaseCommandHandler
{
    public function handle(int $chatId, int $userId, string $text, array $update): void
    {
        $help = "📚 *Доступные команды:*\n\n";

        $keyboard = [
            'keyboard' => [
                ['❓ Пацаны']
            ],
            'resize_keyboard' => true
        ];


        $this->sendMessage($chatId, $help, $keyboard);
    }
}
