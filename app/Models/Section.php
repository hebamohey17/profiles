<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Section extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'type',
        'title',
    ];

    /**
     * Get the resumes that have this section.
     */
    public function resumes(): BelongsToMany
    {
        return $this->belongsToMany(Resume::class, 'resume_section')
            ->withPivot('order')
            ->withTimestamps()
            ->orderByPivot('order');
    }

    /**
     * Get the section title by type (e.g. for Filament relation manager titles).
     */
    public static function titleForType(string $type, ?string $fallback = null): string
    {
        $section = static::where('type', $type)->first();

        return $section?->title ?? $fallback ?? ucfirst($type);
    }
}
