<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    // Корневой Blade-шаблон, в который монтируется Vue-приложение
    protected $rootView = 'app';

    // Используем стандартную версию ассетов (Vite)
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    // Глобально передаём данные авторизованного пользователя во все Inertia-страницы
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
        ];
    }
}
