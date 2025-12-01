<?php

namespace App\Repositories;

use App\Models\CustomerReview;

class CustomerReviewRepository
{
    public function all()
    {
        return CustomerReview::latest()->get();
    }

    public function find($id)
    {
        return CustomerReview::find($id);
    }

    public function create(array $data)
    {
        return CustomerReview::create($data);
    }

    public function update($id, array $data)
    {
        $review = $this->find($id);
        if ($review) {
            $review->update($data);
        }
        return $review;
    }

    public function delete($id)
    {
        $review = $this->find($id);
        if ($review) {
            return $review->delete();
        }
        return false;
    }

    public function getBySubsection($subsectionId)
    {
        return CustomerReview::where('subsection_id', $subsectionId)->latest()->get();
    }



public function getByType(string $type)
{
    return CustomerReview::where('type', $type)->get();
}

}
