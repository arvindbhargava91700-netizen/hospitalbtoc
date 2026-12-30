<?php

namespace App\Providers;

use App\Models\WebSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $webSetting = null;
        if (Schema::hasTable('web_settings')) {
            $webSetting = WebSetting::first();

            if ($webSetting && $webSetting->email_enabled && $webSetting->mail_host && $webSetting->mail_username) {
                Config::set('mail.default', $webSetting->mail_mailer ?: 'smtp');
                Config::set('mail.mailers.smtp.host', $webSetting->mail_host);
                Config::set('mail.mailers.smtp.port', (int) ($webSetting->mail_port ?: 587));
                Config::set('mail.mailers.smtp.encryption', $webSetting->mail_encryption ?: null);
                Config::set('mail.mailers.smtp.username', $webSetting->mail_username);
                Config::set('mail.mailers.smtp.password', $webSetting->mail_password);
                Config::set('mail.from.address', $webSetting->mail_from_address ?: $webSetting->mail_username);
                Config::set('mail.from.name', $webSetting->mail_from_name ?: ($webSetting->site_name ?: config('app.name')));
            }
        }

        View::share('webSetting', $webSetting);
    }
}
