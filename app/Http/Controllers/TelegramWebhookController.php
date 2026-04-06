<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramWebhookController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $update = Telegram::getWebhookUpdate();
        $message = $update->getMessage();

        if ($message && str_starts_with((string) $message->text, '/start')) {
            Telegram::sendMessage([
                'chat_id' => $message->chat->id,
                'text' => "Лапки 足跡\nКрасота живет в деталях.",
                'reply_markup' => json_encode([
                    'inline_keyboard' => [[
                        [
                            'text' => 'Открыть миниапп',
                            'web_app' => ['url' => config('services.telegram.webapp_url')],
                        ],
                    ]],
                ], JSON_THROW_ON_ERROR),
            ]);
        }

        return response()->json(['ok' => true]);
    }
}
