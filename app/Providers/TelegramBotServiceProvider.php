<?php

namespace App\Providers;

use App\Services\Telegram\Handlers\MessageHandlerManager;
use App\Services\Telegram\Handlers\StartCommandHandler;
use App\Services\Telegram\Handlers\HelpCommandHandler;
use App\Services\Telegram\Handlers\DefaultMessageHandler;
use Illuminate\Support\ServiceProvider;

class TelegramBotServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Регистрируем менеджер обработчиков как синглтон
        $this->app->singleton(MessageHandlerManager::class, function ($app) {
            $manager = new MessageHandlerManager();

            // Регистрируем обработчики команд
            $manager->registerCommand('/start', StartCommandHandler::class);
            $manager->registerCommand('/help', HelpCommandHandler::class);

            // Регистрируем обработчик по умолчанию
            $manager->setDefaultHandler(DefaultMessageHandler::class);

            return $manager;
        });
    }

    public function boot(): void
    {
        $manager = app(MessageHandlerManager::class);

        // Устанавливаем обработчик по умолчанию
        $manager->setDefaultHandler(DefaultMessageHandler::class);

        // Регистрируем команды
        $manager->registerCommand('/start', StartCommandHandler::class);
        $manager->registerCommand('/help', HelpCommandHandler::class);
    }
}
