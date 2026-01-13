<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    // Подлючение к фабрикам
    use HasFactory;

    // Принадлежит одной категории
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Имеет много объявлений
    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }
}
