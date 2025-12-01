<?php
// app/Repositories/ComplaintRepository.php

namespace App\Repositories;

use App\Models\Complaint;

class ComplaintRepository
{
    public function create(array $data): Complaint
    {
        return Complaint::create($data);
    }


    public function getByUserId(int $userId)
    {
        return Complaint::where('user_id', $userId)->latest()->get();
    }
    public function filterComplaints(?int $userId = null, ?string $search = null)
    {
        return Complaint::with('user')
        ->when($userId, function ($query, $userId) {
                $query->where('user_id', $userId);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('service_number', 'like', "%$search%")
                      ->orWhere('service_name', 'like', "%$search%")
                      ->orWhere('description', 'like', "%$search%")
                      ->orWhere('type_complaint', 'like', "%$search%")
                      ->orWhere('type', 'like', "%$search%")
                      ->orWhere('preference', 'like', "%$search%")
                      ->orWhere('status', 'like', "%$search%");
                });
            })
            ->latest()
            ->get();
    }

    public function findById($id)
    {
        return Complaint::findOrFail($id);
    }
    
     public function updateStatus(Complaint $complaint, string $status): Complaint
    {
        $complaint->status = $status;
        $complaint->save();
        return $complaint;
    }

}
