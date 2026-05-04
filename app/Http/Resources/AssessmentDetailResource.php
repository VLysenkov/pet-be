<?php

namespace App\Http\Resources;

use App\Models\Assessment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class AssessmentDetailResource extends JsonResource
{
    public function __construct(
        Assessment $resource,
        private readonly Collection $selfScoresByTopic,
    ) {
        parent::__construct($resource);
    }

    public function toArray(Request $request): array
    {
        /** @var Assessment $a */
        $a = $this->resource;

        return [
            'id' => $a->id,
            'status' => $a->status,
            'candidate' => [
                'id' => $a->candidate->id,
                'name' => $a->candidate->name,
            ],
            'expert' => [
                'id' => $a->expert->id,
                'name' => $a->expert->name,
            ],
            'topics' => $a->skillMatrix->topics->map(function ($topic) use ($a) {
                $result = $a->results->firstWhere('topic_id', $topic->id);

                return [
                    'topic_id' => $topic->id,
                    'title' => $topic->title,
                    'self_score' => $result?->self_score ?? $this->selfScoresByTopic->get($topic->id)?->self_score,
                    'expert_score' => $result?->expert_score,
                    'feedback' => $result?->feedback,
                ];
            }),
        ];
    }
}
