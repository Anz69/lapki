<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use App\Models\User;
use App\Services\Telegram\TelegramWebAppAuthService;
use Closure;
use Illuminate\Auth\AuthManager;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class AuthenticateTelegramWebApp
{
    public function __construct(
        protected TelegramWebAppAuthService $telegramWebAppAuthService,
        protected AuthManager $auth,
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (app()->runningUnitTests()) {
            return $next($request);
        }

        if ($this->auth->check()) {
            return $next($request);
        }

        $initData = (string) ($request->header('X-Telegram-Init-Data') ?: $request->query('initData', ''));

        if ($initData === '') {
            if (app()->isLocal()) {
                $user = User::query()->firstOrCreate(
                    ['email' => 'dev@lapki.app'],
                    ['name' => 'Local Dev', 'password' => bcrypt('password'), 'is_admin' => true]
                );

                $this->auth->login($user);
                return $next($request);
            }

            abort(401, 'Telegram auth payload is required.');
        }

        try {
            $data = $this->telegramWebAppAuthService->validateAndExtract($initData);
        } catch (Throwable $exception) {
            report($exception);
            abort(401, 'Telegram auth failed.');
        }

        $adminIds = Setting::getValue('telegram_admin_ids', config('services.telegram.admin_ids', []));
        $adminIds = is_array($adminIds) ? array_map('strval', $adminIds) : [];
        $isAdminByTelegram = in_array((string) $data['telegram_id'], $adminIds, true);

        $user = User::query()->firstOrNew(['telegram_id' => $data['telegram_id']]);
        $user->fill([
            'name' => $data['name'],
            'telegram_username' => $data['telegram_username'],
            'telegram_first_name' => $data['telegram_first_name'],
            'telegram_last_name' => $data['telegram_last_name'],
        ]);
        $user->is_admin = (bool) $user->is_admin || $isAdminByTelegram;
        $user->save();

        $this->auth->login($user);

        return $next($request);
    }
}
