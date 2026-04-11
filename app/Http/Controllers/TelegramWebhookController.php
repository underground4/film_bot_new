<?php

namespace App\Http\Controllers;

use App\Services\Telegram\Handlers\MessageHandlerManager;
use Illuminate\Http\Request;

class TelegramWebhookController extends Controller
{
    protected MessageHandlerManager $handlerManager;

    public function __construct(MessageHandlerManager $handlerManager)
    {
        $this->handlerManager = $handlerManager;
    }

    public function handle(Request $request)
    {
        $update = $request->all();

        \Log::error(print_r($update, true));

        // Передаем обновление в менеджер обработчиков
        $this->handlerManager->handle($update);

        return response()->json(['status' => 'ok']);
    }
}
