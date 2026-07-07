<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFacultyWillingnessRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mentorship_program_id' => ['required', 'integer', 'exists:mentorship_programs,id'],
            'title' => ['required', 'string', 'max:255'],
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
            'assign_to' => ['required', 'string', 'in:select_all,faculty,staff'],
            'selected_designations' => ['nullable', 'array'],
            'selected_designations.*' => ['integer', 'exists:designations,id'],
            'selected_employees' => ['required', 'array', 'min:1'],
            'selected_employees.*' => ['integer', 'exists:users,id'],
        ];
    }
}
