<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgreementForm extends Model
{
    /** @use HasFactory<\Database\Factories\AgreementFormFactory> */
    use HasFactory;

    protected $fillable = [
        'mentorship_program_id',
        'faculty_willingness_id',
        'title',
        'from_date',
        'to_date',
        'selected_programs',
        'selected_employees',
        'selected_classes',
        'selected_students',
        'submitted_students',
        'xlsx_file_path',
        'email_csv_file_path',
        'assigned_by',
    ];

    protected $casts = [
        'from_date' => 'date',
        'to_date' => 'date',
        'selected_programs' => 'array',
        'selected_employees' => 'array',
        'selected_classes' => 'array',
        'selected_students' => 'array',
        'submitted_students' => 'array',
    ];

    public function mentorshipProgram()
    {
        return $this->belongsTo(mentorshipProgram::class, 'mentorship_program_id');
    }

    public function facultyWillingness()
    {
        return $this->belongsTo(FacultyWillingness::class, 'faculty_willingness_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
