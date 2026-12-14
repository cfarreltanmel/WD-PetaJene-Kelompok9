<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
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
        View::composer('*', function ($view): void {
            $mode = session('app_mode', request()->cookie('app_mode', 'lite'));
            $appMode = in_array($mode, ['lite', 'normal'], true) ? $mode : 'lite';

            $view->with([
                'appMode' => $appMode,
                'isLiteMode' => $appMode === 'lite',
            ]);
        });
    }
}
