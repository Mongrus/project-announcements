<?php

namespace App\Http\Controllers\Announcement;

use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementCreateRequest;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AnnouncementController extends Controller
{
    public function index(Category $category, Subcategory $subcategory)
    {
        // Формируем breadcrumbs, который описывали в AppServiceProvider
        request()->attributes->set('breadcrumbs', [
        ['label' => 'Главная', 'route' => 'welcome'],
        ['label' => 'Категории', 'route' => 'category'],
        ['label' => $category->title, 'route' => 'subcategory', 'params' => [$category->id]],
        ['label' => $subcategory->title],
        ]);

        // Проверка связности категории и подкатегории. Если не правильный запрос то выбрасываем 404
        abort_if($subcategory->category_id !== $category->id, 404);

        // Получаем объявления подкатегории с авторами, отсортированные по дате создания
        $announcements = $subcategory->announcements()
        ->with('author')
        ->latest()
        ->get();

        return Inertia::render('Announcement/Announcement', [
            'announcements' => $announcements
        ]);
    }

    public function store(AnnouncementCreateRequest $request)
    {
        // Валидация через кастомный AnnouncementCreateRequest
        $data = $request->validated();

        // Заполняем данные для создания нового объявления в БД и создаем его
        Announcement::create([
            'title' => $data['title'],
            'body' => $data['body'],
            'category_id' => $data['category_id'],
            'subcategory_id' => $data['subcategory_id'],
            'author_id' => Auth::user()->id,
            'confirmed' => false
        ]);

        // Редирект + флеш сообщение
        return redirect()
        ->route('announcement.create')
        ->with('success', 'Ваше объявление успешно опубликовано!');
    }

    public function create()
    {
        // Берем категории + подкатегории из БД, что бы их использовать в представлении Vue
        $categories = Category::with('subcategories')->get();
        return Inertia::render('Announcement/CreateAnnouncement', [
            'categories' => $categories
        ]);
    }

    public function moderation()
    {
        // Берем все не подтвержденные объявления вместе с ['author', 'category', 'subcategory'], которые к ним относятся
        $announcements = Announcement::where('confirmed', false)
        ->with(['author', 'category', 'subcategory'])
        ->get();

        return Inertia::render('Admin/Moderation', [
            'announcements' => $announcements
        ]);
    }

    public function confirmed(Announcement $announcement)
    {
        // На этом маршруте работает только Админ, если нет то ошибка 403
        abort_if(!auth()->user()?->is_admin, 403);

        // Обновляем данные в БД
        $announcement->update([
            'confirmed' => true,
        ]);

        // Возврат на предыдущую страницу с выводом флеш сообщения
        return back()->with('success', 'Статья одобрена!');
    }

    public function delete(Announcement $announcement)
    {
        // Удаляем нужное объявление, передаем при этом сразу полностью нужную сущность а не только id
        $announcement->delete();

        return back()->with('success', 'Статья удалена!');
    }
}
