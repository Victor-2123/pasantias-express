<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['text', 'category', 'options'];

    protected $casts = [
        'options' => 'array',
    ];
}
