<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MentorshipClass extends Model
{
    /** @use HasFactory<\Database\Factories\MentorshipClassFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'program',
        'academic_session',
    ];
}
