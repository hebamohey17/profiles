<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resume extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'bio',
    ];

    /**
     * Get the user that owns the resume.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the educations for the resume.
     */
    public function educations(): HasMany
    {
        return $this->hasMany(Education::class)->orderBy('position');
    }

    /**
     * Get the experiences for the resume.
     */
    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class)->orderBy('position');
    }

    /**
     * Get the gallery images for the resume.
     */
    public function galleryImages(): HasMany
    {
        return $this->hasMany(GalleryImage::class)->orderBy('position');
    }

    /**
     * Get the social links for the resume.
     */
    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class)->orderBy('position');
    }

    /**
     * Get the sections for the resume with ordering.
     */
    public function sections(): BelongsToMany
    {
        return $this->belongsToMany(Section::class, 'resume_section')
            ->withPivot('order')
            ->withTimestamps()
            ->orderBy('resume_section.order', 'asc');
    }
}
