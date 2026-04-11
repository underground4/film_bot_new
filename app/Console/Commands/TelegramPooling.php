<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Telegram\Bot\Api;
use Telegram\Bot\Exceptions\TelegramSDKException;

#[Signature('telegram:polling')]
#[Description('Command description')]
class TelegramPooling extends Command
{
    /**
     * Execute the console command.
     * @throws TelegramSDKException
     */
    public function handle()
    {
        $telegram = new Api(config('telegram.bots.film_bot.token'));

        $this->info("🤖 Бот запущен в режиме polling...");

        // Получаем обновления
        $updates = $telegram->getUpdates();

        foreach ($updates as $update) {
            $message = $update->getMessage();
            if ($message && $message->getText()) {
                $this->info("Получено: " . $message->getText());

                // Отправляем ответ
                $telegram->sendMessage([
                    'chat_id' => $message->getChat()->getId(),
                    'text' => 'Получил твое сообщение!'
                ]);
            }
        }
    }
}
