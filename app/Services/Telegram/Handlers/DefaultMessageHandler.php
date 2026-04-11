<?php

namespace App\Services\Telegram\Handlers;

use Telegram\Bot\Api;

class DefaultMessageHandler extends BaseCommandHandler
{
    public function handle(int $chatId, int $userId, string $text, array $update): void
    {
//        $text = mb_strtolower($text);
//
//        // Определяем интенты пользователя
//        if (str_contains($text, 'каталог') || str_contains($text, 'товар')) {
//            $this->showCatalog($chatId);
//        } elseif (str_contains($text, 'контакт')) {
//            $this->showContacts($chatId);
//        } elseif (str_contains($text, 'помощь')) {
//            $this->sendMessage($chatId, "Используйте /help для списка команд");
//        } else {
//            $this->sendMessage($chatId, "Я вас не понял. Напишите /help чтобы увидеть команды.");
//        }
        // Проверяем, что чат существует
        if (!$this->isValidChat($chatId)) {
            \Log::warning('Invalid chat ID', ['chat_id' => $chatId]);
            return;
        }

        // Ваша логика отправки
        try {
            $telegram = app(\Telegram\Bot\Api::class);
            $telegram->sendMessage([
                'chat_id' => $chatId,
                'text' => "Вы написали: " . $text
            ]);
        } catch (\Telegram\Bot\Exceptions\TelegramOtherException $e) {
            if (str_contains($e->getMessage(), 'chat not found')) {
                \Log::warning('Chat not found, ignoring', ['chat_id' => $chatId]);
            } else {
                throw $e;
            }
        }
    }

    private function showCatalog(int $chatId): void
    {
        $catalog = "🛍 *Наш каталог:*\n\n";
        $catalog .= "1️⃣ Товар А - 1000₽\n";
        $catalog .= "2️⃣ Товар Б - 2000₽\n";
        $catalog .= "3️⃣ Товар В - 3000₽\n\n";
        $catalog .= "Напишите номер товара для заказа";

        $this->sendMessage($chatId, $catalog);
    }

    private function showContacts(int $chatId): void
    {
        $contacts = "📞 *Наши контакты:*\n\n";
        $contacts .= "Email: support@example.com\n";
        $contacts .= "Телефон: +7 (999) 123-45-67";

        $this->sendMessage($chatId, $contacts);
    }

    private function isValidChat(int $chatId): bool
    {
        // Можно проверить через getChat
        try {
            $telegram = app(Api::class);
            $telegram->getChat(['chat_id' => $chatId]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
