<?php

namespace App\Services\Telegram\Handlers;

use App\Services\TelegramLogger;
use Illuminate\Container\Container;

class MessageHandlerManager
{
    protected array $commands = [];
    protected string $defaultHandler;
    protected Container $container;

    public function __construct()
    {
        $this->container = Container::getInstance();
    }

    public function registerCommand(string $command, string $handlerClass): void
    {
        $this->commands[$command] = $handlerClass;
    }

    public function setDefaultHandler(string $handlerClass): void
    {
        $this->defaultHandler = $handlerClass;
    }

    public function handle(array $update): void
    {
        $message = $update['message'] ?? null;

        if (!$message) {
            return;
        }

        $chatId = $message['chat']['id'];
        $userId = $message['from']['id'] ?? null;
        $text = $message['text'] ?? '';

        // Сохраняем сообщение пользователя
        $this->saveUserMessage($chatId, $userId, $text);

        // Определяем обработчик
        $handlerClass = $this->defaultHandler;

        if (str_starts_with($text, '/')) {
            $command = explode(' ', $text)[0];
            if (isset($this->commands[$command])) {
                $handlerClass = $this->commands[$command];
            }
        }

        // Вызываем обработчик
        $handler = $this->container->make($handlerClass);
        $handler->handle($chatId, $userId, $text, $update);
    }

    private function saveUserMessage(int $chatId, ?int $userId, string $text): void
    {
        if (empty($text)) {
            return;
        }

        $logger = $this->container->make(TelegramLogger::class);
        $logger->userMessage($chatId, $userId, $text);
    }
}
