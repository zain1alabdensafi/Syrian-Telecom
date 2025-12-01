<?php
namespace App\Http\Controllers;

use App\Http\Requests\MediaContentRequest;
use App\Http\Requests\StoreContentRequest;
use App\Http\Requests\StoreMultipleContentRequest;
use App\Http\Requests\UpdateMediaContentRequest;
use App\Http\Requests\UpdateMultipleContentRequest;
use App\Services\ContentService;
use App\Services\MediaContentService;
use Illuminate\Http\Request;

class MediaContentController extends Controller {
    protected $mediaContentService;
    protected $contentService;

    public function __construct(MediaContentService $mediaContentService,ContentService $contentService) {
        $this->mediaContentService = $mediaContentService;
        $this->contentService = $contentService;
    }


    public function index()
    {
        try {
            $media = $this->mediaContentService->getAllMedia();
            return response()->json(['data' => $media], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'حدث خطأ أثناء جلب الوسائط',
                'error' => $e->getMessage()
            ], 500);
        }
    }



    // إضافة وسائط لمحتوى
    public function store(MediaContentRequest $request, $contentId)
{
    try {
    $media = $this->mediaContentService->addMediaToContent(
        $contentId,
        $request->hasFile('media') ? $request->file('media') : [],
        $request->input('title', []),
        $request->hasFile('file_for_hr') ? $request->file('file_for_hr') : []
    );



        return $this->formatResponse('تم إضافة الوسائط بنجاح', true, $media);
    } catch (\Exception $e) {
    return response()->json([
        'message' => 'فشل في إضافة الوسائط',
        'error' => $e->getMessage(), // ✨ هذا يعرض الخطأ الحقيقي
        'trace' => $e->getTraceAsString(), // اختياري: لتتبع مكان الخطأ
        'succeeded' => false,
        'data' => []
    ], 500);
}

}


    // تعديل وسائط
        public function update(UpdateMediaContentRequest $request, $id)
    {
        try {
            $mediaFile = $request->file('media');
            $fileForHR = $request->file('file_for_hr');
            $title = $request->input('title', []);

            $media = $this->mediaContentService->updateMedia($id, $mediaFile, $title, $fileForHR);

            if (!$media) {
                return $this->formatResponse('لم يتم العثور على الوسائط أو لم يتم التحديث', false, [], 404);
            }

            return $this->formatResponse('تم التحديث بنجاح', true, $media);
        } catch (\Exception $e) {
            return $this->formatResponse('فشل في التحديث: ' . $e->getMessage(), false, [], 500);
        }
    }





    // حذف وسائط
    public function destroy($id)
{
    try {
        $deleted = $this->mediaContentService->deleteMedia($id);

        if ($deleted) {
            return response()->json(['message' => 'تم الحذف بنجاح']);
        } else {
            return response()->json(['message' => 'معرف الميديا الذي تطلبه غير موجود'], 404);
        }
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'حدث خطأ أثناء عملية الحذف',
            'error' => $e->getMessage()
        ], 500);
    }
}

   public function show(Request $request, $contentId)
{
    try {
        $media = $this->mediaContentService->getMediaByContentId($contentId);

        return $this->formatResponse('تم جلب الوسائط بنجاح', true, $media);
    } catch (\Exception $e) {
        return $this->formatResponse($e->getMessage(), false, [], 404);
    }
}


    protected function formatResponse($message, $succeeded, $data = [], $status = 200)
{
    return response()->json([
        'message' => $message,
        'succeeded' => $succeeded,
        'data' => $data
    ], $status);
}

public function storeWithMedia(StoreContentRequest $request)
{
    try {
        $data = $request->validated();

        $mediaFiles = [
            'media' => $request->file('media', []),
            'file_for_hr' => $request->file('file_for_hr', []),
        ];

        $result = $this->mediaContentService->storeWithMedia($data, $mediaFiles);

        return response()->json([
            'message' => 'تم إنشاء المحتوى' . (count($result['media']) ? ' وإضافة الوسائط' : '') . ' بنجاح.',
            'succeeded' => true,
            'data' => $result,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'فشل في إنشاء المحتوى أو الوسائط.',
            'succeeded' => false,
            'error' => $e->getMessage(),
        ], 500);
    }
}


public function storeWithMultipleHRFiles(StoreMultipleContentRequest $request)
{
    try {
        $data = $request->validated();

        $mediaFiles = [
            'media' => $request->file('media', []),
        ];

        // قراءة مصفوفة العناصر items[] (كل عنصر يحتوي title + file_for_hr[])
        $items = [];
        foreach ($request->input('items', []) as $key => $item) {
            $items[] = [
                'title' => $item['title'] ?? ['ar' => '', 'en' => ''],
                'file_for_hr' => $request->file("items.$key.file_for_hr", []),
            ];
        }

        $result = $this->mediaContentService->storeWithMultipleHRFiles($data, $mediaFiles, $items);

        return response()->json([
            'message' => 'تم إنشاء المحتوى مع ملفات HR متعددة.',
            'succeeded' => true,
            'data' => $result,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'فشل في إنشاء المحتوى أو الوسائط.',
            'succeeded' => false,
            'error' => $e->getMessage(),
        ], 500);
    }
}

public function updateWithMultipleHRFiles(UpdateMultipleContentRequest $request, $id)
{
    try {
        $data = $request->validated();

        $mediaFiles = [
            'media' => $request->file('media', []),
        ];

        $items = [];
        foreach ($request->input('items', []) as $key => $item) {
            $items[] = [
                'title' => $item['title'] ?? ['ar' => '', 'en' => ''],
                'file_for_hr' => $request->file("items.$key.file_for_hr", []),
            ];
        }

        $result = $this->mediaContentService->updateWithMultipleHRFiles($id, $data, $mediaFiles, $items);

        return response()->json([
            'message' => 'تم تعديل المحتوى مع ملفات HR بنجاح.',
            'succeeded' => true,
            'data' => $result,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'فشل في تعديل المحتوى أو الوسائط.',
            'succeeded' => false,
            'error' => $e->getMessage(),
        ], 500);
    }
}


}
//t5