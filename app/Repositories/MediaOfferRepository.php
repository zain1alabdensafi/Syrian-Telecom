<?php
namespace App\Repositories;

use App\Models\MediaOffer;

class MediaOfferRepository
{
    public function createMultiple(array $data)
    {
      $now = now();
    foreach ($data as &$item) {
        $item['created_at'] = $now;
        $item['updated_at'] = $now;
    }
    return MediaOffer::insert($data);
}

    public function findByOffer($offerId)
    {
        return MediaOffer::where('offer_id', $offerId)->get();
    }

    public function update($id, array $data)
    {
        $media = MediaOffer::find($id);
        if ($media) {
            $media->update($data);
            return $media;
        }
        return null;
    }

    public function delete($id)
    {
        return MediaOffer::destroy($id);
    }

    public function deleteByOfferId($offerId)
{
    \App\Models\MediaOffer::where('offer_id', $offerId)->delete();
}


}
//t6