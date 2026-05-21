<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GeneratePromptRequest extends FormRequest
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
            'prompt_type' => ['required', 'string', 'exists:prompt_templates,prompt_type'],
            'ai_profile_id' => ['required', 'integer', 'exists:ai_profiles,id'],
            'current_phase' => ['nullable', 'string', 'max:255'],
            'source_documents' => ['nullable', 'array'],
            'source_documents.*' => ['string', 'max:255'],
        ];
    }
}
