<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyTelegramWebhook
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Получаем токен из заголовка (Telegram отправляет его в X-Telegram-Bot-Api-Secret-Token)
        $telegramToken = $request->header('X-Telegram-Bot-Api-Secret-Token');

        // Сравниваем с токеном из настроек
        $expectedToken = config('telegram.webhook_secret');

        if (!$expectedToken || $telegramToken !== $expectedToken) {
            \Log::warning('Invalid webhook secret token', [
                'received' => $telegramToken,
                'expected_exists' => (bool)$expectedToken
            ]);

            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
