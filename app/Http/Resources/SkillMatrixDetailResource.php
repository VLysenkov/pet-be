<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SkillMatrixDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return array_merge(
            SkillMatrixSummaryResource::make($this->resource)->resolve(),
            [
                'topics' => TopicResource::collection($this->topics)->resolve(),
            ]
        );
    }
}
