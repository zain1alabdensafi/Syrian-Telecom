<?php
namespace App\Http\Controllers;

use App\Http\Requests\OfferRequest;
use App\Services\OfferService;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    protected $offerService;

    public function __construct(OfferService $offerService)
    {
        $this->offerService = $offerService;
    }
    
   public function index(Request $request)
{
    $filters = $request->only(['locale', 'type_offer']);

    $offers = $this->offerService->getAllOffers($filters);

    return response()->json([
        'message' => 'تم جلب البيانات بنجاح',
        'succeeded' => true,
        'data' => $offers,
    ]);
}

    
 public function store(OfferRequest $request)
{
    try {
        $offer = $this->offerService->createOfferWithMedia($request);
        return response()->json($offer, 201);
    } catch (\Exception $e) {
        return response()->json(['error' => 'حدث خطأ غير متوقع'], 500);
    }
}

public function show(Request $request, $id)
{
    $locale = $request->query('locale'); // لا تضع app()->setLocale هنا لأنه غير ضروري

    $offer = $this->offerService->getOffer($id, $locale); // مرر اللغة إلى الخدمة
    if (!$offer) {
        return response()->json([
            'message' => 'العرض غير موجود',
            'succeeded' => false,
            'data' => [],
        ], 404);
    }

    return response()->json([
        'message' => 'تم جلب بيانات العرض بنجاح',
        'succeeded' => true,
        'data' => $offer,
    ]);
}

    public function update(Request $request, $id)
{
    $data = $request->all();

    if ($request->hasFile('files')) {
        $data['files'] = $request->file('files');
    }

    $offer = $this->offerService->updateOffer($id, $data);

    if (!$offer) {
        return response()->json([
            'message' => 'العرض غير موجود',
            'succeeded' => false,
            'data' => [],
        ], 404);
    }

    return response()->json([
        'message' => 'تم تعديل العرض بنجاح',
        'succeeded' => true,
        'data' => $offer,
    ]);
}


    public function destroy($id)
    {
        $deleted = $this->offerService->deleteOffer($id);
        return response()->json(['deleted' => (bool) $deleted]);
    }
}
