<?php

namespace App\Services;

use App\Models\SiteSetting;
use App\Models\SmtpSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SettingsService
{
    public function site(): ?SiteSetting
    {
        if (! Schema::hasTable('site_settings')) {
            return null;
        }

        return Cache::rememberForever('settings.site', fn (): ?SiteSetting => SiteSetting::query()->first());
    }

    public function smtp(): ?SmtpSetting
    {
        if (! Schema::hasTable('smtp_settings')) {
            return null;
        }

        return Cache::rememberForever('settings.smtp', fn (): ?SmtpSetting => SmtpSetting::query()->first());
    }

    public function forget(): void
    {
        Cache::forget('settings.site');
        Cache::forget('settings.smtp');
    }
}
