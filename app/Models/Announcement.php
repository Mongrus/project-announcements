<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;


    // Поля рзрешенные для массового обновления
    protected $fillable = [
    'title',
    'body',
    'category_id',
    'subcategory_id',
    'author_id',
    'likes',
    'confirmed',
    ];

    // Принадлежит одной категории
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Принадлежит одной подкатегории
    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    // Принадлежит одному автору
    public function author()
    {
        return $this->belongsTo(User::class);
    }

}
