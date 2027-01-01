<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Carbon;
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
        Carbon::setLocale('id');

        View::composer(['layouts.public', 'layouts.guest', 'layouts.admin', 'public.*'], function ($view) {
            static $settings = null;

            if ($settings === null) {
                $settings = Schema::hasTable('settings')
                    ? Setting::allAsArray()
                    : [];
            }

            $view->with('siteSettings', $settings);
        });
    }
}
