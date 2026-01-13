<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    // Выполняем когда приложение запустилось
    public function boot(): void
    {
        // Передает Inertia::share данные во все Vue страницы автоматически

        // Глобаально передаем хлебные крошки
        Inertia::share('breadcrumbs', function () {
            return request()->attributes->get('breadcrumbs', []);
        });

        // Глобально передаем флеш сообщения
        Inertia::share([
        'flash' => fn () => [
        'success' => session('success'),
        'error'   => session('error'),
        ],
    ]);
    }
}
