<?php

namespace Tests\Feature;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Resume;
use App\Models\User;
use Tests\TestCase;

class ResumeApiTest extends TestCase
{
    public function test_index_returns_user_resumes_with_factory_data(): void
    {
        $user = User::factory()->create(['name' => 'Jane Doe', 'email' => 'jane@example.com']);
        Resume::factory()->count(2)->create(['user_id' => $user->id]);

        $response = $this->getJson("/api/users/{$user->id}/resumes");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'user_id' => $user->id,
                    'user_name' => 'Jane Doe',
                    'user_email' => 'jane@example.com',
                ],
            ]);
        $this->assertCount(2, $response->json('data.resumes'));
    }

    public function test_index_returns_404_when_user_not_found(): void
    {
        $response = $this->getJson('/api/users/99999/resumes');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'User not found',
            ]);
    }

    public function test_index_returns_empty_resumes_when_user_has_none(): void
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/users/{$user->id}/resumes");

        $response->assertStatus(200)
            ->assertJsonPath('data.user_id', $user->id);
        $this->assertCount(0, $response->json('data.resumes'));
    }

    public function test_show_returns_resume_with_relations_using_factory(): void
    {
        $user = User::factory()->create();
        $resume = Resume::factory()->create([
            'user_id' => $user->id,
            'title' => 'My Resume',
        ]);
        Education::factory()->count(2)->create(['resume_id' => $resume->id]);
        Experience::factory()->create(['resume_id' => $resume->id]);

        $response = $this->getJson("/api/resumes/{$resume->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $resume->id,
                    'title' => 'My Resume',
                ],
            ]);
        $data = $response->json('data');
        $this->assertArrayHasKey('user', $data);
        $this->assertArrayHasKey('sections', $data);
        $this->assertIsArray($data['sections']);
    }

    public function test_show_returns_404_when_resume_not_found(): void
    {
        $response = $this->getJson('/api/resumes/99999');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Resume not found',
            ]);
    }
}
