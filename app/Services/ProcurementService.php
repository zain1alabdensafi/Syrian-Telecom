<?php

namespace App\Services;

use App\Repositories\ProcurementRepository;

class ProcurementService
{
    protected $repo;

    public function __construct(ProcurementRepository $repo)
    {
        $this->repo = $repo;
    }

    public function list(
    ?string $type,
    ?string $fromDate,
    ?string $toDate,
    ?string $orderingOrganization,
    ?string $keyword
) {
    return $this->repo->getAll($type, $fromDate, $toDate, $orderingOrganization, $keyword);
}


    public function create(array $data)
    {
        return $this->repo->create($data);
    }

    public function get($id)
    {
        return $this->repo->findById($id);
    }

    public function update($id, array $data)
    {
        return $this->repo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repo->delete($id);
    }
}
