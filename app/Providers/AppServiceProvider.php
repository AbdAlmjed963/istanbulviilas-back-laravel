<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
      // إخبار لارافيل بالمسار الجديد للمجلد العام
        $this->app->bind('path.public', function() {
            return '/home/istanbul/public_html/api.istanbulviillas.com';
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
