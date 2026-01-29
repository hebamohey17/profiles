<?php

namespace Tests\Unit;

use App\Exceptions\NotFoundException;
use App\Models\Resume;
use App\Models\User;
use App\Services\ResumeService;
use Tests\TestCase;

class ResumeServiceTest extends TestCase
{
    protected ResumeService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ResumeService;
    }

    public function test_get_resumes_by_user_id_returns_user_and_resumes(): void
    {
        $user = User::factory()->create();
        Resume::factory()->count(2)->create(['user_id' => $user->id]);

        $result = $this->service->getResumesByUserId($user->id);

        $this->assertIsArray($result);
        $this->assertSame($user->id, $result['user_id']);
        $this->assertSame($user->name, $result['user_name']);
        $this->assertSame($user->email, $result['user_email']);
        $this->assertCount(2, $result['resumes']);
    }

    public function test_get_resumes_by_user_id_throws_when_user_not_found(): void
    {
        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('User not found');

        $this->service->getResumesByUserId(99999);
    }

    public function test_get_resumes_by_user_id_returns_empty_list_when_no_resumes(): void
    {
        $user = User::factory()->create();

        $result = $this->service->getResumesByUserId($user->id);

        $this->assertSame($user->id, $result['user_id']);
        $this->assertCount(0, $result['resumes']);
    }

    public function test_get_resume_by_id_returns_resume_resource(): void
    {
        $user = User::factory()->create();
        $resume = Resume::factory()->create(['user_id' => $user->id, 'title' => 'My CV']);

        $result = $this->service->getResumeById($resume->id);

        $this->assertInstanceOf(\App\Http\Resources\ResumeResource::class, $result);
        $this->assertEquals($resume->id, $result->resource->id);
        $this->assertSame('My CV', $result->resource->title);
    }

    public function test_get_resume_by_id_throws_when_resume_not_found(): void
    {
        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('Resume not found');

        $this->service->getResumeById(99999);
    }
}
