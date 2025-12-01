<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobApplicationRequest;
use Illuminate\Http\Request;
use App\Services\JobApplicationService;
use Illuminate\Http\JsonResponse;
use App\Traits\CleanEmptyAttributesTrait;


class JobApplicationController extends Controller
{
    protected $service;
    
    

    public function __construct(JobApplicationService $service)
    {
        $this->service = $service;
    }

    public function index(): JsonResponse
    {
        $data = $this->service->list();
        return $this->successResponse($data, 'Listed successfully');
    }

    public function show($id): JsonResponse
    {
        $data = $this->service->show($id);
        return $this->successResponse($data, 'Fetched successfully');
    }

    public function store(StoreJobApplicationRequest $request): JsonResponse
{
    $application = $this->service->create($request->all());

    return response()->json([
        'message' => 'Application submitted successfully',
        'data' => $application
    ]);
}


    public function update(Request $request, $id): JsonResponse
    {
        $data = $this->service->update($id, $request->all());
        return $this->successResponse($data, 'Updated successfully');
    }

    public function destroy($id): JsonResponse
    {
        $this->service->delete($id);
        return $this->successResponse(null, 'Deleted successfully');
    }

    protected function successResponse($data, string $message = '', int $code = 200): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'succeeded' => true,
            'data' => $data,
        ], $code);
    }
}
