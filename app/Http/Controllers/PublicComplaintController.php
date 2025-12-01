<?php

// app/Http/Controllers/ComplaintController.php

namespace App\Http\Controllers;


use App\Http\Requests\PublicComplaintRequest;
use App\Http\Requests\UpdateComplaintStatusRequest;
use App\Models\User;
use App\Services\PublicComplaintService;
use App\Traits\ApiResponseTrait;
use App\Traits\CleanResponeTrait;
use Illuminate\Support\Facades\Auth;
use Exception;

class PublicComplaintController extends Controller
{
    use CleanResponeTrait;

    protected $service;

    public function __construct(PublicComplaintService $service)
    {
        $this->service = $service;
    }

    public function store(PublicComplaintRequest $request)
    {
        try {
            $complaint = $this->service->submitComplaint($request->validated());
            return $this->successResponse($complaint, 'تم إرسال الشكوى بنجاح.');
        } catch (Exception $e) {
            return $this->errorResponse('فشل في إرسال الشكوى.', 500, ['error' => $e->getMessage()]);
        }
    }

    public function index()
    {
        try {
              $user = Auth::user();
        
        // التحقق باستخدام whereHas بدون تحميل العلاقة كاملة
            $isAllowed = User::where('id', $user->id)
            ->whereHas('job_offer', function($q) {
                $q->whereIn('position', ['Admin', 'callcenter']);
            })->exists();

        if (!$isAllowed) {
            return $this->errorResponse('غير مصرح لك بالوصول', 403);
        }

            $complaints = $this->service->listComplaintsForCallCenter();
            return $this->successResponse($complaints, 'قائمة الشكاوى');
        } catch (Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء جلب الشكاوى.', 500, ['error' => $e->getMessage()]);
        }
    }

    public function updateStatus(UpdateComplaintStatusRequest $request, $id)
    {
        try {
         $user = Auth::user();
        
        // التحقق باستخدام whereHas بدون تحميل العلاقة كاملة
            $isAllowed = User::where('id', $user->id)
            ->whereHas('job_offer', function($q) {
                $q->whereIn('position', ['Admin', 'callcenter']);
            })->exists();

        if (!$isAllowed) {
            return $this->errorResponse('غير مصرح لك بالوصول', 403);
        }
        
            $complaint = $this->service->updateComplaintStatus($id, $request->validated());
            return $this->successResponse($complaint, 'تم تعديل حالة الشكوى بنجاح.');
        } catch (Exception $e) {
            return $this->errorResponse('فشل في تعديل الحالة.', 500, ['error' => $e->getMessage()]);
        }
    }

    public function show($id)
{
    $complaint = $this->service->getComplaintById($id);

    if (!$complaint) {
        return $this->errorResponse('الشكوى غير موجودة', 404);
    }

    return $this->successResponse($complaint, 'تفاصيل الشكوى');
}

}
