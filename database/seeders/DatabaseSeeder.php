<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Обычные пользователи 10
        User::factory(10)->create();

        // Админ
        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('123456')
        ]);

        // Категории
        Category::factory(5)->create()->each(
            function ($category) {

                // Подкатегории
                Subcategory::factory(rand(3, 6))
                ->for($category)
                ->create()
                ->each(function ($subcategory) use ($category) {

                    // Объявления
                    Announcement::factory(rand(3, 6))->create([
                        'category_id' => $category->id,
                        'subcategory_id' => $subcategory->id,
                        'author_id' => fn () => User::inRandomOrder()->value('id'),
                    ]);

                });
            }
        );

    }
}
