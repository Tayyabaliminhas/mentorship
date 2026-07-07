<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacultyWillingness extends Model
{
    /** @use HasFactory<\Database\Factories\FacultyWillingnessFactory> */
    use HasFactory;

    protected $fillable = [
        'mentorship_program_id',
        'title',
        'from_date',
        'to_date',
        'assign_to',
        'selected_designations',
        'selected_employees',
        'submitted_employees',
        'assigned_by',
    ];

    protected $casts = [
        'from_date' => 'date',
        'to_date' => 'date',
        'selected_designations' => 'array',
        'selected_employees' => 'array',
        'submitted_employees' => 'array',
    ];

    public function mentorshipProgram()
    {
        return $this->belongsTo(mentorshipProgram::class, 'mentorship_program_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
