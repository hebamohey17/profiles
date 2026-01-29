<?php

namespace Tests\Unit;

use App\Builders\ResumeQueryBuilder;
use App\Models\Resume;
use App\Models\User;
use Tests\TestCase;

class ResumeQueryBuilderTest extends TestCase
{
    public function test_for_user_returns_only_that_users_resumes(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        Resume::factory()->create(['user_id' => $user->id, 'title' => 'Mine']);
        Resume::factory()->create(['user_id' => $other->id, 'title' => 'Other']);

        $resumes = ResumeQueryBuilder::forUser($user->id)->get();

        $this->assertCount(1, $resumes);
        $this->assertSame('Mine', $resumes->first()->title);
    }

    public function test_for_user_returns_empty_when_user_has_no_resumes(): void
    {
        $user = User::factory()->create();

        $resumes = ResumeQueryBuilder::forUser($user->id)->get();

        $this->assertCount(0, $resumes);
    }

    public function test_for_show_returns_resume_by_id_with_relations(): void
    {
        $user = User::factory()->create();
        $resume = Resume::factory()->create(['user_id' => $user->id]);

        $found = ResumeQueryBuilder::forShow($resume->id)->first();

        $this->assertNotNull($found);
        $this->assertSame($resume->id, $found->id);
        $this->assertTrue($found->relationLoaded('user'));
        $this->assertTrue($found->relationLoaded('sections'));
        $this->assertTrue($found->relationLoaded('educations'));
        $this->assertTrue($found->relationLoaded('experiences'));
        $this->assertTrue($found->relationLoaded('galleryImages'));
    }

    public function test_for_show_returns_null_when_resume_does_not_exist(): void
    {
        $found = ResumeQueryBuilder::forShow(99999)->first();

        $this->assertNull($found);
    }
}
