<?php
// app/Repositories/ComplaintRepository.php

namespace App\Repositories;


use App\Models\PublicComplaint;

class PublicComplaintRepository
{
    public function store(array $data)
    {
        return PublicComplaint::create($data);
    }

    public function getAllForCallCenter()
    {
        return PublicComplaint::latest()->get();
    }

    public function find($id)
    {
    return PublicComplaint::find($id);
    }

     public function update($id, array $data)
    {
        $complaint = $this->find($id);
        if ($complaint) {
            $complaint->update($data);
        }
        return $complaint;
    }
}
