<?php

namespace App\Http\Requests;

use App\Models\SkillMatrix;
use Illuminate\Foundation\Http\FormRequest;

class BookAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $skillMatrixId = (int) $this->input('skill_matrix_id');

        if (! $user || ! $skillMatrixId) {
            return false;
        }

        $skillMatrix = SkillMatrix::query()->find($skillMatrixId);

        return $skillMatrix !== null
            && $user->can('book', [\App\Models\Assessment::class, (int) $skillMatrix->company_id]);
    }

    public function rules(): array
    {
        return [
            'skill_matrix_id' => ['required', 'integer', 'exists:skill_matrices,id'],
            'slot_id' => ['required', 'integer', 'exists:slots,id'],
        ];
    }
}
