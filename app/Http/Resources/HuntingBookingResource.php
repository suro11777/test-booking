<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HuntingBookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'tour_name' => $this->resource->tour_name,
            'hunter_name' => $this->resource->hunter_name,
            'date' => $this->resource->date,
            'participants_count' => $this->resource->participants_count,
            'guide' => new GuideResource($this->whenLoaded('guide')),
        ];
    }
}
