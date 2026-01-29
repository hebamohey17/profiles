<?php

namespace App\Http\Resources;

use App\Http\Resources\EducationResource;
use App\Http\Resources\ExperienceResource;
use App\Http\Resources\GalleryImageResource;
use App\Http\Resources\SocialLinkResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SectionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * Accepts either a Section model or an array ['section' => Section, 'resume' => Resume].
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $section = $this->getSection();
        $resume = $this->getResume();

        $sectionData = [
            'id' => $section->id,
            'type' => $section->type,
            'title' => $section->title,
        ];

        if ($section->pivot) {
            $sectionData['order'] = $section->pivot->order;
        }

        $sectionData['data'] = $this->getSectionData($section, $resume);

        return $sectionData;
    }

    /**
     * Get the section model from the resource.
     */
    protected function getSection()
    {
        return is_array($this->resource) ? $this->resource['section'] : $this->resource;
    }

    /**
     * Get the resume model from the resource (when passed from ResumeResource).
     */
    protected function getResume()
    {
        return is_array($this->resource) ? ($this->resource['resume'] ?? null) : null;
    }

    /**
     * Get section data based on type (educations, experiences, or gallery_images).
     *
     * @param  \App\Models\Section  $section
     * @param  \App\Models\Resume|null  $resume
     * @return array|\Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    protected function getSectionData($section, $resume)
    {
        if (! $resume) {
            return [];
        }

        return match ($section->type) {
            'education' => $resume->relationLoaded('educations')
                ? EducationResource::collection($resume->educations)
                : [],
            'experience' => $resume->relationLoaded('experiences')
                ? ExperienceResource::collection($resume->experiences)
                : [],
            'gallery' => $resume->relationLoaded('galleryImages')
                ? GalleryImageResource::collection($resume->galleryImages)
                : [],
            'social_media' => $resume->relationLoaded('socialLinks')
                ? SocialLinkResource::collection($resume->socialLinks)
                : [],
            default => [],
        };
    }
}
