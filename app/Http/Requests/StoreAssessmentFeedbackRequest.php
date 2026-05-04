<?php

namespace App\Http\Requests;

use App\Models\Assessment;
use Illuminate\Foundation\Http\FormRequest;

class StoreAssessmentFeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        $assessment = $this->route('assessment');

        return $assessment !== null
            && ($this->user()?->can('storeFeedback', $assessment) ?? false);
    }

    public function rules(): array
    {
        return [
            'results' => ['required', 'array', 'min:1'],
            'results.*.topic_id' => ['required', 'integer', 'exists:topics,id'],
            'results.*.expert_score' => ['required', 'integer', 'min:1', 'max:5'],
            'results.*.feedback' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
