<?php

namespace App\Http\Requests;

use App\Models\SkillMatrix;
use Illuminate\Foundation\Http\FormRequest;

class StoreSelfAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $skillMatrix = $this->route('skillMatrix');

        return $skillMatrix !== null
            && ($this->user()?->can('submitSelfAssessment', $skillMatrix) ?? false);
    }

    public function rules(): array
    {
        return [
            'topics' => ['required', 'array', 'min:1'],
            'topics.*.topic_id' => ['required', 'integer', 'exists:topics,id'],
            'topics.*.is_selected' => ['required', 'boolean'],
            'topics.*.self_score' => ['nullable', 'integer', 'min:1', 'max:5'],
        ];
    }
}
