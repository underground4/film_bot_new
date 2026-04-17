<?php

namespace App\Services\Telegram\Handlers;

class DefaultMessageHandler extends BaseCommandHandler
{
    public function handle(int $chatId, int $userId, string $text, array $update): void
    {
        $targetChannelId = '-1001651133693';

        $chatMember = $this->getChatMember($targetChannelId, $userId);

        // Получаем статус пользователя
        $status = $chatMember->get('status');

        $text = mb_strtolower($text);

        if (in_array($status, ['creator', 'administrator', 'member'])) {
            // Определяем интенты пользователя
            if (str_contains($text, 'пацаны')) {
                $this->sendMessage($chatId, "https://t.me/serial_patsany_5");
            } else {
                $this->sendMessage($chatId, "Я вас не понял. Напишите /help чтобы увидеть команды.");
            }
        } else {
            $this->sendMessage($chatId, '❌ Вы не подписаны на канал. Пожалуйста, подпишитесь: https://t.me/patsany4', [
                'inline_keyboard' => [
                    [
                        ['text' => '📢 Подписаться', 'url' => 'https://t.me/patsany4']
                    ]
                ]
            ]);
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
}
