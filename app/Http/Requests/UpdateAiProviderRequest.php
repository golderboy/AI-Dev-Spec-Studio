<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAiProviderRequest extends FormRequest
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
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        $providerId = $this->route('aiProvider')?->id;

        return [
            'provider_name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:ai_providers,slug,'.$providerId],
            'provider_type' => ['required', 'string', 'in:openai_compatible,generic_http,ollama_native,openai_compatible_local'],
            'api_base_url' => ['nullable', 'url'],
            'api_key_env_name' => ['nullable', 'string', 'max:255'],
            'default_model' => ['nullable', 'string', 'max:255'],
            'default_temperature' => ['required', 'numeric', 'min:0', 'max:2'],
            'timeout_seconds' => ['required', 'integer', 'min:5', 'max:180'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
