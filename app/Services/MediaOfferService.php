<?php
namespace App\Services;

use App\Repositories\MediaOfferRepository;
use Illuminate\Support\Facades\Storage;

class MediaOfferService
{
    protected $mediaRepo;

    public function __construct(MediaOfferRepository $mediaRepo)
    {
        $this->mediaRepo = $mediaRepo;
    }

    public function getByOffer($offerId)
    {
        return $this->mediaRepo->findByOffer($offerId);
    }

    public function update($id, $request)
    {
        $data = [];

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('public/uploads/offers');
            $fileUrl = asset('storage/uploads/offers/' . basename($path));
            $data['file'] = $fileUrl;
        }

        if ($request->type) {
            $data['type'] = $request->type;
        }

        return $this->mediaRepo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->mediaRepo->delete($id);
    }
}
//t7