<?php

namespace App\Services\Telegram\Handlers;

class HelpCommandHandler extends BaseCommandHandler
{
    public function handle(int $chatId, int $userId, string $text, array $update): void
    {
        $help = "📚 *Доступные команды:*\n\n";
        $help .= "/start - Начать работу\n";
        $help .= "/help - Помощь\n";
        $help .= "/catalog - Показать каталог\n";
        $help .= "/contacts - Контакты\n\n";
        $help .= "✏️ Вы также можете просто написать мне сообщение!";

        $this->sendMessage($chatId, $help);
    }
}
