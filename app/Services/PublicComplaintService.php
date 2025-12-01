<?php

// app/Services/ComplaintService.php

namespace App\Services;

use App\Repositories\PublicComplaintRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PublicComplaintService
{
    protected $repository;

    public function __construct(PublicComplaintRepository $repository)
    {
        $this->repository = $repository;
    }

    public function submitComplaint(array $data)
    {
        
        return $this->repository->store($data);
    }

    public function listComplaintsForCallCenter()
    {
        return $this->repository->getAllForCallCenter();
    }

    
    public function updateComplaintStatus($id, array $data)
    {
        $complaint = $this->repository->find($id);
        if (!$complaint) {
            throw new ModelNotFoundException("Complaint not found");
        }

        return $this->repository->update($id, ['status' => $data['status']]);
    }

    public function getComplaintById($id)
{
    return $this->repository->find($id);
}

}
