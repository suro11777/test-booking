<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\GuideRequest;
use App\Http\Resources\GuideResource;
use App\Models\Guide;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GuideListController extends Controller
{
    public function __invoke(GuideRequest $request): AnonymousResourceCollection
    {
        $guides = Guide::query()
            ->where('is_active', true)
            ->when($request->filled('min_experience'), function ($query) use ($request) {
                $query->where('experience_years', '>=', $request->validated('min_experience'));
            })
            ->paginate();

        return GuideResource::collection($guides);
    }
}
