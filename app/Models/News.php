<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $table = 'news'; // <--- Tambahkan ini!

    protected $fillable = ['title', 'content', 'image', 'slug'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
