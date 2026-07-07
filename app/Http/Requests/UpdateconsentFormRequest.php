<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HandlesJsonArrays;

class UpdateconsentFormRequest extends FormRequest
{
    use HandlesJsonArrays;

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
            'title' => ['required', 'string', 'max:255'],
            'mentorship_program_id' => ['nullable', 'exists:mentorship_programs,id'],
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
            'selected_classes' => ['nullable', 'array'],
            'selected_classes.*' => ['string', 'max:255'],
            'selected_students' => ['nullable', 'array'],
            'selected_students.*' => ['string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->decodeJsonArrays(['selected_classes', 'selected_students']);
    }
}
