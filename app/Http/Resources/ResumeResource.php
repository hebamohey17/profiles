<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResumeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $orderedSections = $this->relationLoaded('sections')
            ? $this->sections()->orderBy('resume_section.order')->get()
            : collect();

        $sectionPayloads = $orderedSections->map(fn ($section) => ['section' => $section, 'resume' => $this->resource]);
        $sectionsData = SectionResource::collection($sectionPayloads)->resolve();
        $sectionsKeyed = collect($sectionsData)->sortBy('order')->keyBy('type');

        return [
            'id' => $this->id,
            'title' => $this->title,
            'bio' => $this->bio,
            'user' => $this->when($this->relationLoaded('user'), fn () => new UserResource($this->user)),
            'sections' => $sectionsKeyed,
        ];
    }
}
