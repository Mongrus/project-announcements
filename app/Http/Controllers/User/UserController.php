<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index()
    {
        // Выводим в админку всех пользователей, кроме самого Админа (по id аунтификации)
        $users = User::where('id', '!=', Auth::user()->id)->get();

        return Inertia::render('User/AllUsers', [
            'users' => $users
        ]);
    }

    public function banned(User $user)
    {
        // Бан и разбан пользователей одним действием
        $user->is_banned = !$user->is_banned;
        $user->save();

        return back()->with('success', 'Статус юзера успешно изменен!');
    }

    public function edit(User $user)
    {
        return Inertia::render('User/UpdateUser', [
            'user' => $user
        ]);
    }

    public function update(Request $request, User $user)
    {
        // Это действие у нас без валидации, так как использовать его будет только админ
        $user->update($request->only([
            'name',
            'email',
            'is_admin',
        ]));

        // Редирект на нужную страницу со списком всех пользователей
        return redirect()
        ->route('users')
        ->with('success', 'Пользователь обновлён');
    }
}
