<?php

namespace App\Http\Requests;

use App\Models\ProjectIntake;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreIntakeRequest extends FormRequest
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
            'problem_statement' => ['required', 'string'],
            'project_goal' => ['required', 'string'],
            'primary_users' => ['required', 'string'],
            'secondary_users' => ['nullable', 'string'],
            'data_source' => ['required', 'string'],
            'read_write_mode' => ['required', 'string', 'in:'.implode(',', ProjectIntake::READ_WRITE_MODES)],
            'known_tables' => ['nullable', 'string'],
            'known_fields' => ['nullable', 'string'],
            'screens_required' => ['required', 'string'],
            'filters_required' => ['nullable', 'string'],
            'reports_required' => ['nullable', 'string'],
            'charts_required' => ['nullable', 'string'],
            'constraints' => ['required', 'string'],
            'non_goals' => ['nullable', 'string'],
            'target_ai_tools' => ['required', 'array', 'min:1'],
            'target_ai_tools.*' => ['string', 'in:'.implode(',', ProjectIntake::TARGET_AI_TOOLS)],
            'export_documents' => ['required', 'array', 'min:1'],
            'export_documents.*' => ['string', 'in:'.implode(',', ProjectIntake::EXPORT_DOCUMENTS)],
            'notes' => ['nullable', 'string'],
        ];
    }
}
