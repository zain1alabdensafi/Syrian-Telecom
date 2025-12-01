<?php

// app/Http/Controllers/JobAnnouncementController.php
namespace App\Http\Controllers;

use App\Http\Requests\StoreJobAnnouncementRequest;
use App\Http\Requests\StoreJobAnnouncementWithMediaRequest;
use App\Services\JobAnnouncementService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Exception;

class JobAnnouncementController extends Controller
{
    use ApiResponseTrait;

    protected $jobAnnouncementService;

    public function __construct(JobAnnouncementService $service)
    {
        $this->jobAnnouncementService = $service;
    }

    public function index(): JsonResponse
    {
        try {
            $lang = request()->query('lang');
            $search = request()->query('search');
            $jobAnnouncementId = request()->query('job_announcement_id');

            $data = $this->jobAnnouncementService->list($lang, $search, $jobAnnouncementId);
            return $this->successResponse($data, 'Listed successfully');
        } catch (Exception $e) {
            return $this->errorResponse('Failed to fetch job announcements');
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $lang = request()->query('lang');
            $data = $this->jobAnnouncementService->show($id, $lang);
            return $this->successResponse($data, 'Fetched successfully');
        } catch (Exception $e) {
            return $this->errorResponse('Failed to fetch job announcement');
        }
    }

    public function store(StoreJobAnnouncementRequest $request): JsonResponse
    {
        try {
            $data = $this->jobAnnouncementService->store($request->validated());
            return $this->successResponse($data, 'Created successfully', 201);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to create job announcement');
        }
    }

    public function update(StoreJobAnnouncementRequest $request, $id): JsonResponse
    {
        try {
            $data = $this->jobAnnouncementService->update($id, $request->validated());
            return $this->successResponse($data, 'Updated successfully');
        } catch (Exception $e) {
            return $this->errorResponse('Failed to update job announcement');
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $this->jobAnnouncementService->delete($id);
            return $this->successResponse([], 'Deleted successfully');
        } catch (Exception $e) {
            return $this->errorResponse('Failed to delete job announcement');
        }
    }

public function storeWithMedia(StoreJobAnnouncementWithMediaRequest $request): JsonResponse
{
    try {
        
        $announcement = $this->jobAnnouncementService->createWithMedia($request->validated());

        return $this->successResponse($announcement->load('mediaFiles'), 'Job announcement with media created successfully', 201);
    } catch (\Exception $e) {
        return $this->errorResponse('Failed to create job announcement with media');
    }
}

public function updateStatus($id): JsonResponse
{
    try {
        $status = request()->input('status');

        // تحقق أن القيمة إما 0 أو 1
        if (!in_array($status, [0, 1, '0', '1'], true)) {
            return $this->errorResponse('Invalid status value. It must be 0 or 1.', 422);
        }

        $announcement = $this->jobAnnouncementService->updateStatus($id, (int) $status);

        return $this->successResponse($announcement, 'Status updated successfully');
    } catch (Exception $e) {
        return $this->errorResponse('Failed to update status');
    }
}

}
