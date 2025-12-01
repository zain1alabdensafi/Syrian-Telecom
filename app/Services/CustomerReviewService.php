<?php

namespace App\Services;

use App\Models\SubSection;
use App\Repositories\CustomerReviewRepository;
use App\Enums\SubSectionTitleEnum;

class CustomerReviewService
{
    protected $reviewRepo;

    public function __construct(CustomerReviewRepository $reviewRepo)
    {
        $this->reviewRepo = $reviewRepo;
    }

    public function getAll()
    {
        return $this->reviewRepo->all();
    }

    public function getBySubsection($subsectionId)
    {
        return $this->reviewRepo->getBySubsection($subsectionId);
    }

    public function find($id)
    {
        return $this->reviewRepo->find($id);
    }

    public function create(array $data)
    {
        return $this->reviewRepo->create($data);
    }

    public function update($id, array $data)
    {
        return $this->reviewRepo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->reviewRepo->delete($id);
    }

    // App\Services\CustomerReviewService.php

public function getReviewsByType(string $type)
{
    // التحقق من أن النوع صالح (اختياري)
    $allowedTypes = ['Internet', 'Waiting', 'SpecialRate', 'Yasham Card'];
    if (!in_array($type, $allowedTypes)) {
        throw new \InvalidArgumentException('النوع غير صالح');
    }

    return $this->reviewRepo->getByType($type);
}

}
