<?php

namespace App\Models;

use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'date',
        'status',
    ];

    protected $casts = [
        'title' => 'string', 
        'description' => 'string', 
        'date' => 'date', 
        'status' => TaskStatus::class, 
    ];
}
