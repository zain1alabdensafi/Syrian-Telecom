<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerReviewRequest;
use App\Services\CustomerReviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomerReviewController extends Controller
{
    protected $service;

    public function __construct(CustomerReviewService $service)
    {
        $this->service = $service;
    }

    protected function formatResponse($message, $succeeded, $data = [], $status = 200)
    {
        return response()->json([
            'message' => $message,
            'succeeded' => $succeeded,
            'data' => $data
        ], $status);
    }

    public function index(Request $request)
    {
        try {
            $subsectionId = $request->query('subsection_id');
            $reviews = $subsectionId
                ? $this->service->getBySubsection($subsectionId)
                : $this->service->getAll();

            return $this->formatResponse('تم جلب الآراء بنجاح', true, $reviews);
        } catch (\Exception $e) {
            Log::error('CustomerReview index error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء جلب الآراء', false, [], 500);
        }
    }

    public function store(CustomerReviewRequest $request)
    {
        try {
            $review = $this->service->create($request->validated());

            return $this->formatResponse('تم إضافة الرأي بنجاح', true, $review, 201);
        } catch (\Exception $e) {
            Log::error('CustomerReview store error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء إضافة الرأي', false, [], 500);
        }
    }

    public function show($id)
    {
        $review = $this->service->find($id);
        if (!$review) {
            return $this->formatResponse('الرأي غير موجود', false, [], 404);
        }
        return $this->formatResponse('تم جلب الرأي بنجاح', true, $review);
    }

    public function update(CustomerReviewRequest $request, $id)
    {
        try {
            $review = $this->service->update($id, $request->validated());
            if (!$review) {
                return $this->formatResponse('الرأي غير موجود', false, [], 404);
            }
            return $this->formatResponse('تم تحديث الرأي بنجاح', true, $review);
        } catch (\Exception $e) {
            Log::error('CustomerReview update error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء تحديث الرأي', false, [], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->service->delete($id);
            if (!$deleted) {
                return $this->formatResponse('الرأي غير موجود', false, [], 404);
            }
            return $this->formatResponse('تم حذف الرأي بنجاح', true);
        } catch (\Exception $e) {
            Log::error('CustomerReview delete error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء حذف الرأي', false, [], 500);
        }
    }

    // App\Http\Controllers\CustomerReviewController.php

public function getByType(Request $request, $type)
{
    try {
        $reviews = $this->service->getReviewsByType($type);

        return response()->json([
            'message' => 'تم جلب الآراء بنجاح حسب النوع',
            'succeeded' => true,
            'data' => $reviews
        ]);
    } catch (\InvalidArgumentException $e) {
        return response()->json([
            'message' => $e->getMessage(),
            'succeeded' => false,
            'data' => []
        ], 400);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'حدث خطأ أثناء جلب الآراء',
            'succeeded' => false,
            'data' => []
        ], 500);
    }
}

}
