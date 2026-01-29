<?php

namespace App\Services;

use App\Builders\ResumeQueryBuilder;
use App\Exceptions\NotFoundException;
use App\Http\Resources\ResumeResource;
use App\Models\User;

class ResumeService
{
    /**
     * Get all resumes for a user.
     *
     * @throws NotFoundException
     */
    public function getResumesByUserId(int|string $userId): array
    {
        $user = User::find($userId);

        if (! $user) {
            throw new NotFoundException('User not found');
        }

        $resumes = ResumeQueryBuilder::forUser($userId)->get();

        return [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'resumes' => ResumeResource::collection($resumes),
        ];
    }

    /**
     * Get a single resume by ID.
     *
     * @throws NotFoundException
     */
    public function getResumeById(int|string $resumeId): ResumeResource
    {
        $resume = ResumeQueryBuilder::forShow($resumeId)->first();

        if (! $resume) {
            throw new NotFoundException('Resume not found');
        }

        return new ResumeResource($resume);
    }
}
