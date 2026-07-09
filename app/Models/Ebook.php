<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ebook extends Model
{
    protected $fillable = [
        'title', 'slug', 'short_description', 'description',
        'price', 'discount_price', 'cover_image', 'file_path',
        'features', 'author_name',
    ];

    protected $casts = [
        'features' => 'array',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

}
