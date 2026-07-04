<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IdeaRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'idea' => ['required', 'min:10', 'max:255']
        ];
    }

    public function messages(): array // optional to add custom messages for validation errors
    {
        return [
            'idea.required' => 'The :attribute field is required.',
            'idea.min' => 'The :attribute must be at least :min characters.',
            'idea.max' => 'The :attribute may not be greater than :max characters.',
        ];
    }
}
