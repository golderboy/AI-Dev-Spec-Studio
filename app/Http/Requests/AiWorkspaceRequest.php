<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AiWorkspaceRequest extends FormRequest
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
        $rules = [
            'mode' => ['required', 'string', 'in:interview,critic,blueprint,generate,rewrite'],
            'ai_session_id' => ['nullable', 'integer', 'exists:ai_sessions,id'],
            'ai_provider_id' => ['nullable', 'integer', 'exists:ai_providers,id'],
            'user_message' => ['nullable', 'string'],
            'context_options' => ['nullable', 'array'],
            'context_options.*' => ['string'],
            'auto_mask' => ['nullable', 'boolean'],
        ];

        if ($this->routeIs('ai.manual-response')) {
            $rules['prompt_preview'] = ['required', 'string'];
            $rules['manual_response'] = ['required', 'string'];
        }

        if ($this->routeIs('ai.local-send')) {
            $rules['ai_provider_id'] = ['required', 'integer', 'exists:ai_providers,id'];
            $rules['prompt_preview'] = ['required', 'string'];
            $rules['confirm_send'] = ['accepted'];
        }

        return $rules;
    }
}
