<?php

namespace App\Services\Telegram;

use App\Models\Booking;
use App\Models\PortfolioItem;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramNotificationService
{
    public function notifyAdminsAboutBooking(Booking $booking): void
    {
        $adminIds = Setting::getValue('telegram_admin_ids', config('services.telegram.admin_ids', []));
        if (! is_array($adminIds) || $adminIds === []) {
            return;
        }

        $text = "Новая заявка #{$booking->id}\n"
            ."Дата: {$booking->start_at?->format('d.m.Y H:i')}\n"
            ."Форма: {$booking->nail_shape}\n"
            ."Дизайн: {$booking->design_type}\n"
            ."Контакт: {$booking->contact_name} {$booking->contact_phone}";

        foreach ($adminIds as $adminId) {
            $this->safeSendMessage((string) $adminId, $text);
        }
    }

    public function postPortfolio(PortfolioItem $item): ?array
    {
        $channelId = Setting::getValue('telegram_channel_id', config('services.telegram.channel_id'));
        if (! $channelId || empty($item->images)) {
            return null;
        }

        try {
            $firstImage = $item->images[0];
            $response = Telegram::sendPhoto([
                'chat_id' => $channelId,
                'photo' => $firstImage,
                'caption' => trim($item->title."\n".$item->caption),
            ]);

            return $response->toArray();
        } catch (\Throwable $exception) {
            Log::error('Telegram portfolio post failed', ['error' => $exception->getMessage()]);
            return null;
        }
    }

    protected function safeSendMessage(string $chatId, string $text): void
    {
        try {
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text' => $text,
            ]);
        } catch (\Throwable $exception) {
            Log::warning('Telegram admin notification failed', ['chat_id' => $chatId, 'error' => $exception->getMessage()]);
        }
    }
}
