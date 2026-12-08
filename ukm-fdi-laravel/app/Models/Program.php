<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $table = 'programs';

    protected $fillable = [
        'title',
        'division',
        'date',
        'status',
        'location',
        'description',
        'image',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
