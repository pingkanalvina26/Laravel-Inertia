<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    /**
     * Kolom yang boleh diisi langsung saat membuat atau memperbarui post.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'content',
    ];
}