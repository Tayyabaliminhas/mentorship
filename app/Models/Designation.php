<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'status',
        'position',
        'is_hod',
    ];

    protected $casts = [
        'is_hod' => 'boolean',
    ];
}
