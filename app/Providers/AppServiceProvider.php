<?php

namespace App\Providers;

use App\Services\Sms\LogDriver;
use App\Services\Sms\SmsManager;
use App\Services\Sms\SmsProviderInterface;
use App\Services\Sms\TwilioDriver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SmsManager::class);

        $this->app->bind(SmsProviderInterface::class, function () {
            return config('services.sms.driver') === 'twilio'
                ? new TwilioDriver
                : new LogDriver;
        });
    }

    public function boot(): void
    {
        // Behind HTTPS proxies / tunnels (ngrok) force secure asset URLs.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Default string length guard for older MySQL if needed:
        \Illuminate\Support\Facades\Schema::defaultStringLength(191);
    }
}
