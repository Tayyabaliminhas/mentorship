<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class consentForm extends Model
{
    /** @use HasFactory<\Database\Factories\ConsentFormFactory> */
    use HasFactory;
    protected $fillable = [
        'title',
        'mentorship_program_id',
        'from_date',
        'to_date',
        'selected_classes',
        'selected_students',
    ];

    protected $casts = [
        'selected_classes' => 'array',
        'selected_students' => 'array',
    ];
    
    public function mentorshipProgram()
    {
        return $this->belongsTo(MentorshipProgram::class, 'mentorship_program_id');
    }
}
