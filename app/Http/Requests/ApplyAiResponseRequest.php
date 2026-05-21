<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplyAiResponseRequest extends FormRequest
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
        return [
            'ai_message_id' => ['nullable', 'integer', 'exists:ai_messages,id', 'required_without:ai_run_id'],
            'ai_run_id' => ['nullable', 'integer', 'exists:ai_runs,id', 'required_without:ai_message_id'],
            'target_document_id' => ['nullable', 'integer', 'exists:documents,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ];
    }
}
