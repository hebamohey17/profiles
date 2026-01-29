<?php

namespace App\Builders;

use App\Models\Resume;
use Illuminate\Database\Eloquent\Builder;

class ResumeQueryBuilder
{
    /**
     * Relations to load for API index (list) response.
     */
    protected static array $indexRelations = [
        'sections',
        'educations',
        'experiences',
        'galleryImages',
        'socialLinks',
    ];

    /**
     * Relations to load for API show (single) response.
     */
    protected static array $showRelations = [
        'user',
        'sections',
        'educations',
        'experiences',
        'galleryImages',
        'socialLinks',
    ];

    /**
     * Get a query builder for listing resumes by user ID.
     */
    public static function forUser(int|string $userId): Builder
    {
        return Resume::query()
            ->where('user_id', $userId)
            ->with(static::$indexRelations);
    }

    /**
     * Get a query builder for fetching a single resume by ID (for API show).
     */
    public static function forShow(int|string $resumeId): Builder
    {
        return Resume::query()
            ->with(static::$showRelations)
            ->where('id', $resumeId);
    }
}
