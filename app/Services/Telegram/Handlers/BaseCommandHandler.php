<?php

namespace App\Services\Telegram\Handlers;

use App\Services\TelegramLogger;
use Telegram\Bot\Api;

abstract class BaseCommandHandler
{
    protected Api $telegram;
    protected TelegramLogger $logger;

    public function __construct()
    {
        $this->telegram = new Api(config('telegram.bots.film_bot.token'));
        $this->logger = app(TelegramLogger::class);
    }

    abstract public function handle(int $chatId, int $userId, string $text, array $update): void;

    protected function sendMessage(int $chatId, string $text, array $replyMarkup = null): void
    {
        $params = [
            'chat_id' => $chatId,
            'text' => $text,
        ];

        if ($replyMarkup) {
            $params['reply_markup'] = json_encode($replyMarkup);
        }

        try {
            $response = $this->telegram->sendMessage($params);
        } catch (\Throwable $exception) {

        }

        // Сохраняем ответ бота
        $this->logger->botMessage($chatId, $text);
    }

    protected function getChatMember(int $chatId, int $userId)
    {
        $chatMember = [];

        try {
            $chatMember = $this->telegram->getChatMember([
                'chat_id' => $chatId,
                'user_id' => $userId
            ]);
        } catch (\Throwable $exception) {
            $chatMember['status'] = 'blocked';
        }

        return $chatMember;
    }
}
