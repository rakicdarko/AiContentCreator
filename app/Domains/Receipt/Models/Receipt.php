<?php

namespace App\Domains\Receipt\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $table = 'receipts';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'ingredients',
        'tags',
        'instructions',
        'prep_time',
        'cook_time',
        'servings',
        'is_published',
    ];

    protected $casts = [
        'ingredients' => 'array',
        'tags' => 'array',
        'is_published' => 'boolean',
    ];
}
