<?php

namespace App\Services\Telegram;

use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;

class TelegramWebAppAuthService
{
    public function validateAndExtract(string $initData): array
    {
        parse_str($initData, $data);

        $hash = Arr::pull($data, 'hash');

        if (! $hash) {
            throw new RuntimeException('Telegram hash is missing.');
        }

        $checkString = collect($data)
            ->sortKeys()
            ->map(fn (mixed $value, string $key): string => $key.'='.$this->normalizeValue($value))
            ->implode("\n");

        $secret = hash_hmac('sha256', config('services.telegram.bot_token'), 'WebAppData', true);
        $expectedHash = hash_hmac('sha256', $checkString, $secret);

        if (! hash_equals($expectedHash, $hash)) {
            throw new RuntimeException('Telegram initData signature is invalid.');
        }

        $authDate = (int) Arr::get($data, 'auth_date');
        if ($authDate > 0 && Carbon::createFromTimestampUTC($authDate)->addHours(12)->isPast()) {
            throw new RuntimeException('Telegram initData is expired.');
        }

        $userJson = Arr::get($data, 'user');
        if (! is_string($userJson)) {
            throw new RuntimeException('Telegram user payload is missing.');
        }

        $telegramUser = json_decode($userJson, true, flags: JSON_THROW_ON_ERROR);

        return [
            'telegram_id' => (string) Arr::get($telegramUser, 'id'),
            'telegram_username' => Arr::get($telegramUser, 'username'),
            'telegram_first_name' => Arr::get($telegramUser, 'first_name'),
            'telegram_last_name' => Arr::get($telegramUser, 'last_name'),
            'name' => trim(
                Str::of((string) Arr::get($telegramUser, 'first_name', ''))
                    ->append(' ')
                    ->append((string) Arr::get($telegramUser, 'last_name', ''))
                    ->value()
            ) ?: (Arr::get($telegramUser, 'username') ? '@'.Arr::get($telegramUser, 'username') : 'Telegram user'),
        ];
    }

    protected function normalizeValue(mixed $value): string
    {
        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        }

        return (string) $value;
    }
}
