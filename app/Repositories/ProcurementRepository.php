<?php

namespace App\Repositories;

use App\Models\Procurement;
use Illuminate\Support\Carbon;

class ProcurementRepository 
{
    public function getAll(
    ?string $type,
    ?string $fromDate,
    ?string $toDate,
    ?string $orderingOrganization,
    ?string $keyword
) {
    
    return Procurement::when($type, fn($q) => $q->where('type', $type))
        ->when($fromDate && $toDate, function ($q) use ($fromDate, $toDate) {
            $q->whereBetween('publication_date', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay(),
            ]);
        })
        ->when($orderingOrganization, fn($q, $org) => $q->where('ordering_organization', 'like', "%$org%"))
        ->when($keyword, function ($q, $keyword) {
            $q->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%$keyword%")
                  ->orWhere('description', 'like', "%$keyword%")
                  ->orWhere('type', 'like', "%$keyword%")
                  ->orWhere('ordering_organization', 'like', "%$keyword%");
            });
        })
        ->latest()
        ->paginate(10);
}


    public function findById($id)
    {
        return Procurement::findOrFail($id);
    }

    public function create(array $data)
    {
        return Procurement::create($data);
    }

    public function update($id, array $data)
    {
        $procurement = $this->findById($id);
        $procurement->update($data);
        return $procurement;
    }

    public function delete($id)
    {
        $procurement = $this->findById($id);
        return $procurement->delete();
    }
}
