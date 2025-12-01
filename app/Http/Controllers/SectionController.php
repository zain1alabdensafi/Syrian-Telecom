<?php

namespace App\Http\Controllers;

use App\Http\Requests\SectionRequest;
use App\Services\SectionService;
use App\Traits\CleanResponeTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SectionController extends Controller
{
    use CleanResponeTrait;
    protected $sectionService;

    public function __construct(SectionService $sectionService)
    {
        $this->sectionService = $sectionService;
    }

   public function index(Request $request): JsonResponse
{
    try{
    $pageId = $request->query('page_id');
    $sections = $this->sectionService->getAll($pageId);

    return $this->successResponse($sections,'تم جلب الأقسام بنجاح');
    } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء جلب الأقسام',  400, ['error' => $e->getMessage()]);
        }
}


    public function store(SectionRequest $request): JsonResponse
    {
        $section = $this->sectionService->create($request->validated());
        return response()->json([
            'message' => 'تم إنشاء القسم بنجاح',
            'succeeded' => true,
            'data' => $section
        ], 201);
    }

    public function show($id): JsonResponse
    {
        try{
        $section = $this->sectionService->getById($id);
        return $this->successResponse($section,'تم جلب القسم بنجاح');
    } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء جلب القسم',  400, ['error' => $e->getMessage()]);
        }
    }

    public function update(SectionRequest $request, $id): JsonResponse
    {
        $section = $this->sectionService->update($id, $request->validated());
        return response()->json([
            'message' => 'تم تحديث القسم بنجاح',
            'succeeded' => true,
            'data' => $section
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $this->sectionService->delete($id);
        return response()->json([
            'message' => 'تم حذف القسم بنجاح',
            'succeeded' => true,
            'data' => null
        ]);
    }

    public function getByPage($pageId): JsonResponse
    {
        $sections = $this->sectionService->getByPage($pageId);
        return response()->json([
            'message' => 'تم جلب الأقسام الخاصة بالصفحة',
            'succeeded' => true,
            'data' => $sections
        ]);
    }
}
//t5