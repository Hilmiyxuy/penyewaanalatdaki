<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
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
    public function boot(): void
    {
        if ($this->app->environment('production') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')) {
            URL::forceScheme('https');
        }

        Carbon::setLocale('id');

        Blade::directive('rupiah', function ($expression) {
            return "<?php echo \App\Support\Format::rupiah($expression); ?>";
        });

        Blade::directive('indoDate', function ($expression) {
            return "<?php echo \App\Support\Format::date($expression); ?>";
        });
    }
}
