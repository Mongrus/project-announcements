<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NotBanned
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    /*
    Проверка пользователя до обработки запроса.
    Если пользователь забанен — доступ запрещается (403).
    Middleware подключается в bootstrap/app.php.
    */
    public function handle(Request $request, Closure $next): Response
    {

        if ($request->user() && $request->user()->is_banned) {
            abort(403, 'Ваш аккаунт заблокирован');
        }

        return $next($request);
    }
}
