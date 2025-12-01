<?php

// app/Http/Controllers/MediaFileController.php
namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaFileRequest;
use App\Http\Requests\UpdateMediaFileRequest;
use App\Services\MediaFileService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class MediaFileController extends Controller
{
    use ApiResponseTrait;

    protected $mediaService;

    public function __construct(MediaFileService $mediaService)
    {
        $this->mediaService = $mediaService;
    }

    public function index(): JsonResponse
    {
        $lang = request()->query('lang');
        $data = $this->mediaService->list($lang);
        return $this->successResponse($data);
    }

    public function show($id): JsonResponse
    {
        $lang = request()->query('lang');
        $data = $this->mediaService->show($id, $lang);
        return $this->successResponse($data);
    }

  public function store(StoreMediaFileRequest $request): JsonResponse
{
    $data = $this->mediaService->store($request->validated());
    return $this->successResponse($data, 'تم الإنشاء بنجاح', 201);
}


    

    public function update(UpdateMediaFileRequest $request, $id): JsonResponse
{
    $data = $this->mediaService->update($id, $request->validated());
    return $this->successResponse($data, 'تم التحديث بنجاح');
}


    public function destroy($id): JsonResponse
    {
        $this->mediaService->delete($id);
        return $this->successResponse([], 'Deleted successfully');
    }
}
