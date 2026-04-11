<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Telegram\Bot\Api;
use Telegram\Bot\Exceptions\TelegramSDKException;

#[Signature('app:set-telegram-webhook {url?} {secret_token?}')]
#[Description('Command description')]
class SetTelegramWebhook extends Command
{
    /**
     * Execute the console command.
     * @throws TelegramSDKException
     */
    public function handle()
    {
        $telegram = new Api(config('telegram.bots.film_bot.token'));

        $url = $this->argument('url') ?? url('/api/telegram/webhook');
        $secretToken = $this->argument('secret_token') ?? '';

        try {
            $telegram->setWebhook(['url' => $url, 'secret_token' => $secretToken]);
            $this->info("✅ Webhook set to: {$url}");
        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
        }
    }
}
