<?php
namespace App\Services;

use App\Http\Requests\OfferRequest;
use App\Models\Offer;
use App\Models\Service;
use App\Models\SubSection;
use App\Repositories\OfferRepository;
use App\Repositories\MediaOfferRepository;
use Illuminate\Support\Facades\Storage;

class OfferService
{
    protected $offerRepo;
    protected $mediaRepo;

    public function __construct(OfferRepository $offerRepo, MediaOfferRepository $mediaRepo)
    {
        $this->offerRepo = $offerRepo;
        $this->mediaRepo = $mediaRepo;
    }

    // public function createOfferWithMedia($request)
    // {
    //     $subsection = SubSection::find($request->subsection_id);
    //     if (!$subsection || !in_array($subsection->subsection_title, ['FixedLinePhone', 'Internet', 'TarassulTv'])) {
    //         return response()->json(['error' => 'قسم فرعي غير صالح'], 400);
    //     }

    //     if ($request->service_id && !Service::find($request->service_id)) {
    //         return response()->json(['error' => 'الخدمة غير موجودة'], 404);
    //     }

    //     $offer = $this->offerRepo->create([
    //         'subsection_id' => $request->subsection_id,
    //         'service_id' => $request->service_id,
    //         'description' => $request->description,
    //         'valid_until' => $request->valid_until,
    //         'price' => $request->price,
    //     ]);

    //     if ($request->hasFile('files')) {
    //         $mediaData = [];

    //         foreach ($request->file('files') as $file) {
    //         $path = $file->store('public/uploads/offers');
    //         $fileUrl = asset('storage/uploads/offers/' . basename($path));

    //         $extension = strtolower($file->getClientOriginalExtension());

    //         // تحديد النوع حسب الامتداد
    //         $type = in_array($extension, ['jpg', 'jpeg', 'png']) ? 'image'
    //             : (in_array($extension, ['mp4', 'mov', 'avi']) ? 'video' 
    //             : 'other');

    //         $mediaData[] = [
    //             'offer_id' => $offer->id,
    //             'type' => $type,
    //             'file' => $fileUrl,
    //         ];
    //     }


    //         $this->mediaRepo->createMultiple($mediaData);
    //     }

    //     return $offer->load('mediaoffers');
    // }
public function getAllOffers(array $filters = [])
{
    $locale = $filters['locale'] ?? null;
    $typeOffer = $filters['type_offer'] ?? null;

    $query = $this->offerRepo->query();

    if ($typeOffer) {
        $query->where('type_offer', $typeOffer);
    }

    $offers = $query->with('mediaoffers')->get();

    return $this->formatOffersWithOptionalLocale($offers, $locale);
}
private function formatOffersWithOptionalLocale($collection, $locale = null)
{
    return $collection->map(function ($model) use ($locale) {
        return $this->formatOffer($model, $locale);
    });
}
private function formatOffer($model, $locale = null)
{
    if (!$model) return null;

    $attributes = collect($model->toArray())
        ->filter(fn($value) => !is_null($value))
        ->toArray();

    // إذا تم تحديد لغة → ترجمة واحدة فقط
    // إذا لم يتم → أرجع كل الترجمات
    if ($model instanceof \App\Models\Offer) {
        if ($locale) {
            $attributes['name_offer'] = $model->getTranslation('name_offer', $locale);
            $attributes['description'] = $model->getTranslation('description', $locale);
        } else {
            $attributes['name_offer'] = $model->getTranslations('name_offer');
            $attributes['description'] = $model->getTranslations('description');
        }
    }

    if ($model->relationLoaded('mediaoffers')) {
        $mediaoffers = $model->mediaoffers->map(function ($media) {
            return collect($media->toArray())
                ->filter(fn($value) => !is_null($value))
                ->toArray();
        });
        $attributes['mediaoffers'] = $mediaoffers;
    }

    return $attributes;
}


public function getOffer($id, $locale = null)
{
    $offer = $this->offerRepo->find($id);
    if (!$offer) return null;
    return $this->formatOffer($offer, $locale);
}


// وظيفة لحذف الحقول null من موديل واحد
private function removeNullFieldsFromModel($model)
{
    if (!$model) return null;

    $locale = app()->getLocale();

    // جلب البيانات بشكل طبيعي باستخدام toArray
    $attributes = collect($model->toArray())
        ->filter(fn($value) => !is_null($value))
        ->toArray();

    // نخصّص الحقول المترجمة لتظهر فقط بلغة واحدة
    if ($model instanceof \App\Models\Offer) {
        $attributes['name_offer'] = $model->getTranslation('name_offer', $locale);
        $attributes['description'] = $model->getTranslation('description', $locale);
    }

    // علاقات mediaoffers
    if ($model->relationLoaded('mediaoffers')) {
        $mediaoffers = $model->mediaoffers->map(function ($media) {
            return collect($media->toArray())
                ->filter(fn($value) => !is_null($value))
                ->toArray();
        });
        $attributes['mediaoffers'] = $mediaoffers;
    }

    return $attributes;
}


// وظيفة لحذف الحقول null من مجموعة موديلات
private function removeNullFieldsFromCollection($collection)
{
    return $collection->map(function($model) {
        return $this->removeNullFieldsFromModel($model);
    });
}


 public function updateOffer($id, $data)
{
    $offer = $this->offerRepo->find($id);
    if (!$offer) {
        return null;
    }

    // تحديث بيانات العرض
    $this->offerRepo->update($id, [
        'type_offer' => $data['type_offer'] ?? null,
        'service_id' => $data['service_id'] ?? null,
        'name_offer' => $data['name_offer'] ?? null,
        'description' => $data['description'] ?? null,
        'valid_until' => $data['valid_until'] ?? null,
        'price' => $data['price'] ?? null,
    ]);

    // تحديث الوسائط إن وُجدت ملفات جديدة
    if (isset($data['files']) && is_array($data['files'])) {
        $this->mediaRepo->deleteByOfferId($id);

        $mediaData = $this->prepareMediaData($data['files'], $id);
        $this->mediaRepo->createMultiple($mediaData);
    }

    return $offer->load('mediaoffers');
}





public function createOfferWithMedia(OfferRequest $request)
{
    $offerData = [
        'type_offer' => $request->type_offer,
        'service_id' => $request->service_id,
        'name_offer' => $request->name_offer,
        'description' => $request->description,
        'valid_until' => $request->valid_until,
        'price' => $request->price,
    ];

    $offer = $this->offerRepo->create($offerData);

    if ($request->hasFile('files')) {
        $mediaData = $this->prepareMediaData($request->file('files'), $offer->id);
        $this->mediaRepo->createMultiple($mediaData);
    }
    
    return $offer->load('mediaoffers');
}


public function deleteOffer($id)
{
    return $this->offerRepo->delete($id);
}

protected function prepareMediaData(array $files, int $offerId): array
{
    $mediaData = [];

    foreach ($files as $file) {
        $path = $file->store('public/uploads/offers');
        $fileUrl = asset('storage/uploads/offers/' . basename($path));

        $extension = strtolower($file->getClientOriginalExtension());
        $type = in_array($extension, ['jpg', 'jpeg', 'png']) ? 'image'
              : (in_array($extension, ['mp4', 'mov', 'avi']) ? 'video' : 'other');

        $mediaData[] = [
            'offer_id' => $offerId,
            'type' => $type,
            'file' => $fileUrl,
        ];
    }

    return $mediaData;
}


}
//t6