<?php

// app/Services/ComplaintService.php

namespace App\Services;

use App\Repositories\ComplaintRepository;
use Illuminate\Support\Facades\Auth;

class ComplaintService
{
    protected $repo;

    public function __construct(ComplaintRepository $repo)
    {
        $this->repo = $repo;
    }

    public function storeComplaint(array $data)
    {
        $data['user_id'] = Auth::id(); // نأخذ المعرف من التوكن
        return $this->repo->create($data);
    }

    public function getUserComplaints()
    {
        $userId = auth()->id();
        return $this->repo->getByUserId($userId);
    }

     public function filterComplaints(?int $userId = null, ?string $search = null)
    {
        return $this->repo->filterComplaints($userId, $search);
    }

    public function updateStatus(int $id, string $status)
    {
        $complaint = $this->repo->findById($id);
        return $this->repo->updateStatus($complaint, $status);
    }
}
