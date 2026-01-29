<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\NotFoundException;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Services\ResumeService;
use Illuminate\Http\JsonResponse;

class ResumeController extends Controller
{
    public function __construct(
        protected ResumeService $resumeService
    ) {}

    /**
     * Get all resumes for a given user ID.
     */
    public function index(string|int $userId): JsonResponse
    {
        try {
        $data = $this->resumeService->getResumesByUserId($userId);

            return ApiResponse::success($data);
        } catch (NotFoundException $e) {
            return ApiResponse::error($e->getMessage(), $e->getStatusCode());
        }
    }

    /**
     * Get a single resume by ID.
     */
    public function show(string|int $resumeId): JsonResponse
    {
        try {
            $data = $this->resumeService->getResumeById($resumeId);

            return ApiResponse::success($data);
        } catch (NotFoundException $e) {
            return ApiResponse::error($e->getMessage(), $e->getStatusCode());
        }
    }
}
