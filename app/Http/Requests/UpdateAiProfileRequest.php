<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAiProfileRequest extends FormRequest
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
        $profileId = $this->route('ai_profile')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:ai_profiles,slug,'.$profileId],
            'description' => ['nullable', 'string'],
            'prompt_style' => ['required', 'string', 'max:255'],
            'max_prompt_length' => ['nullable', 'integer', 'min:1'],
            'supports_long_context' => ['nullable', 'boolean'],
            'supports_code_execution' => ['nullable', 'boolean'],
            'supports_file_context' => ['nullable', 'boolean'],
            'requires_short_instruction' => ['nullable', 'boolean'],
            'default_output_format' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }
}
