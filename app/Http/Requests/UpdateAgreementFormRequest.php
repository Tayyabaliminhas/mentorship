<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAgreementFormRequest extends FormRequest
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
            'faculty_willingness_id' => ['required', 'integer', 'exists:faculty_willingnesses,id'],
            'title' => ['required', 'string', 'max:255'],
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
            'selected_programs' => ['nullable', 'array'],
            'selected_programs.*' => ['string', 'max:255'],
            'selected_employees' => ['nullable', 'array'],
            'selected_employees.*' => ['integer', 'exists:users,id'],
            'selected_classes' => ['nullable', 'array'],
            'selected_classes.*' => ['string', 'max:255'],
            'selected_students' => ['nullable', 'array'],
            'selected_students.*' => ['string', 'max:255'],
        ];
    }
}
