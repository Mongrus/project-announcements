<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            // Привязка по трем айди связанных таблиц
            $table->foreignId('category_id')
            ->constrained()
            ->cascadeOnDelete();
            $table->foreignId('subcategory_id')
            ->constrained()
            ->cascadeOnDelete();
            // Явно указываем таблицу, т.к. конечный столбец с айди будет отличаться названием
            $table->foreignId('author_id')
            ->constrained('users')
            ->cascadeOnDelete();

            $table->string('title');
            $table->text('body');
            $table->boolean('confirmed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
