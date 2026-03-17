<?php

namespace App\Providers;

use App\Services\SettingsService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(SettingsService $settingsService): void
    {
        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        Paginator::defaultView('components.pagination.default');
        Paginator::defaultSimpleView('components.pagination.simple-default');

        $siteSetting = $settingsService->site();
        if ($siteSetting?->app_name) {
            config(['app.name' => $siteSetting->app_name]);
        }

        $smtpSetting = $settingsService->smtp();
        if ($smtpSetting) {
            config([
                'mail.default' => $smtpSetting->mailer ?: config('mail.default'),
                'mail.mailers.smtp.host' => $smtpSetting->host,
                'mail.mailers.smtp.port' => (int) $smtpSetting->port,
                'mail.mailers.smtp.username' => $smtpSetting->username,
                'mail.mailers.smtp.password' => $smtpSetting->password,
                'mail.mailers.smtp.encryption' => $smtpSetting->encryption,
                'mail.from.address' => $smtpSetting->from_address,
                'mail.from.name' => $smtpSetting->from_name,
            ]);
        }
    }
}
