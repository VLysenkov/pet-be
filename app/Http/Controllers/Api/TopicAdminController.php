<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTopicRequest;
use App\Http\Requests\UpdateTopicRequest;
use App\Http\Resources\TopicResource;
use App\Models\SkillMatrix;
use App\Models\Topic;
use App\Services\TopicService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class TopicAdminController extends Controller
{
    public function __construct(
        private readonly TopicService $topicService,
    ) {
    }

    public function store(StoreTopicRequest $request, SkillMatrix $skillMatrix): JsonResponse
    {
        $topic = $this->topicService->create($skillMatrix, $request->validated());

        return TopicResource::make($topic)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function update(UpdateTopicRequest $request, Topic $topic): JsonResponse
    {
        $topic = $this->topicService->update($topic, $request->validated());

        return TopicResource::make($topic)->response();
    }

    public function destroy(Topic $topic): JsonResponse
    {
        $this->topicService->delete($topic);

        return response()->json(['message' => 'Topic deleted.']);
    }
}
