<?php

namespace App\Http\Controllers;

use App\Models\MediaOffer;
use Illuminate\Http\Request;

use App\Services\MediaOfferService;

class MediaOfferController extends Controller
{
    protected $mediaService;

    public function __construct(MediaOfferService $mediaService)
    {
        $this->mediaService = $mediaService;
    }

    public function index($offerId)
    {
        return response()->json($this->mediaService->getByOffer($offerId));
    }

    public function update(Request $request, $id)
    {
        $media = $this->mediaService->update($id, $request);
        if (!$media) {
            return response()->json(['error' => 'الوسيط غير موجود'], 404);
        }
        return response()->json($media);
    }

    public function destroy($id)
    {
        $deleted = $this->mediaService->delete($id);
        return response()->json(['deleted' => (bool) $deleted]);
    }
}
