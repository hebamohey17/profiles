<?php

namespace Tests\Unit;

use App\Http\ApiResponse;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ApiResponseTest extends TestCase
{
    public function test_success_returns_json_with_data_and_200(): void
    {
        $data = ['id' => 1, 'name' => 'Test'];
        $response = TestResponse::fromBaseResponse(ApiResponse::success($data));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function test_success_with_custom_status(): void
    {
        $response = TestResponse::fromBaseResponse(ApiResponse::success(['created' => true], 201));

        $response->assertStatus(201);
        $response->assertJson(['success' => true, 'data' => ['created' => true]]);
    }

    public function test_error_returns_json_with_message_and_status(): void
    {
        $response = TestResponse::fromBaseResponse(ApiResponse::error('Not found', 404));

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Not found',
        ]);
    }

    public function test_error_default_status_is_400(): void
    {
        $response = TestResponse::fromBaseResponse(ApiResponse::error('Bad request'));

        $response->assertStatus(400);
        $response->assertJson(['success' => false, 'message' => 'Bad request']);
    }
}
