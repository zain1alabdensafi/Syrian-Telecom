<?php
// app/Http/Controllers/ComplaintController.php

namespace App\Http\Controllers;

use App\Http\Requests\ComplaintRequest;
use App\Services\ComplaintService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    protected $service;
    use ApiResponseTrait;

    public function __construct(ComplaintService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
{
    try{
    $userId = $request->input('user_id');
    $search = $request->input('search');

    $complaints = $this->service->filterComplaints($userId, $search);

     return $this->successResponse($complaints, 'تم جلب الشكوى بنجاح.');
}  catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء جلب الشكاوى.', 500, $e->getMessage());
        }
}



    public function store(ComplaintRequest $request)
    {
        try {
            $complaint = $this->service->storeComplaint($request->validated());
            return $this->successResponse($complaint, 'تم تقديم الشكوى بنجاح.');
        } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء تقديم الشكوى.', 500, $e->getMessage());
        }
    }

    public function myComplaints()
    {
        try {
            $complaints = $this->service->getUserComplaints();
            return $this->successResponse($complaints, 'تم جلب الشكاوى بنجاح.');
        } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء جلب الشكاوى.', 500, $e->getMessage());
        }
    }

      public function updateStatus(Request $request, $id)
    {
        try{
        $request->validate([
            'status' => 'required|string|in:waiting,in_progress,resolved'
        ]);

        $updatedComplaint = $this->service->updateStatus($id, $request->status);

           return $this->successResponse($updatedComplaint, 'تم تغيير حالة الشكوى بنجاح.');
        } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء تغير حالة الشكوى.', 500, $e->getMessage());
        }
    }
}
