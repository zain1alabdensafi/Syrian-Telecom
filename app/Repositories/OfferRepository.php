<?php
namespace App\Repositories;

use App\Models\Offer;

class OfferRepository
{
    public function create(array $data)
{
    return Offer::create($data);
}


    public function delete($id)
    {
        return Offer::destroy($id);
    }

    
  public function find1($id)
{
    return \App\Models\Offer::find($id);
}

public function update($id, array $data)
{
    $offer = \App\Models\Offer::find($id);
    if ($offer) {
        $offer->update($data);
        return $offer;
    }
    return null;
}

    public function find($id)
    {
        return Offer::with('mediaoffers')->find($id);
    }

    public function all()
    {
        return Offer::with('mediaoffers')->get();
    }
    public function query()
{
    return Offer::query();
}

}
//t5