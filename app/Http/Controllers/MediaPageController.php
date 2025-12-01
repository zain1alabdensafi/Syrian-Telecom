<?php
namespace App\Http\Controllers;

use App\Http\Requests\MediaPageRequest;
use App\Services\MediaPageService;
use Illuminate\Http\Request;

class MediaPageController extends Controller {
    protected $mediaPageService;

    public function __construct(MediaPageService $mediaPageService) {
        $this->mediaPageService = $mediaPageService;
    }

    // إضافة وسائط لصفحة
public function store(MediaPageRequest $request, $pageId) {
    try {
        $files = $request->file('media');
        $media = $this->mediaPageService->addMediaToPage($pageId, $files);
        return $this->formatResponse('تم إضافة الوسائط بنجاح', true, $media);
    } catch (\Exception $e) {
        return $this->formatResponse($e->getMessage(), false, [], 500);
    }
}


public function update(MediaPageRequest $request, $pageId, $id) {
    try {
        
        $files = $request->file('media');
        

        $media = $this->mediaPageService->updateMedia($id, $pageId, $files);
        return $this->formatResponse('تم تعديل الوسائط بنجاح', true, $media);
    } catch (\Exception $e) {
        return $this->formatResponse($e->getMessage(), false, [], 500);
    }
}

public function index($pageId) {
    try {
        $media = $this->mediaPageService->getMediaByPage($pageId);
        return $this->formatResponse('تم جلب الوسائط بنجاح', true, $media);
    } catch (\Exception $e) {
        return $this->formatResponse($e->getMessage(), false, [], 404);
    }
}

protected function formatResponse($message, $success = true, $data = [], $code = 200) {
    return response()->json([
        'message' => $message,
        'succeeded' => $success,
        'data' => $data
    ], $code);
}

public function destroy($pageId, $id)
{
    try {
        $this->mediaPageService->deleteMedia($pageId,$id);

        return $this->formatResponse('تم حذف الوسائط بنجاح', true);
    } catch (\Exception $e) {
        return $this->formatResponse($e->getMessage(), false, [], 500);
    }
}


}
//t