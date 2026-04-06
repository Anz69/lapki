<?php

namespace App\Observers;

use App\Models\PortfolioItem;
use App\Services\Telegram\TelegramNotificationService;
use Illuminate\Support\Carbon;

class PortfolioItemObserver
{
    public function saved(PortfolioItem $portfolioItem): void
    {
        if (! $portfolioItem->is_published || $portfolioItem->telegram_message_id) {
            return;
        }

        $response = app(TelegramNotificationService::class)->postPortfolio($portfolioItem);
        if (! $response) {
            return;
        }

        $portfolioItem->forceFill([
            'telegram_message_id' => (string) data_get($response, 'message_id'),
            'published_at' => $portfolioItem->published_at ?? Carbon::now(),
        ])->saveQuietly();
    }
}
