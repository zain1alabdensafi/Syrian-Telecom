<?php


namespace App\Repositories;

use App\Models\Poll;

class PollRepository
{
    public function all()
    {
        return Poll::all();
    }
    
    public function getActivePoll()
    {
        return Poll::where('active', true)->first();
    }

    public function find($id)
    {
        return Poll::find($id);
    }
     public function create(array $data)
    {
        return Poll::create($data);
    }

    public function update($id, array $data)
    {
        $poll = $this->find($id);
        if ($poll) {
            $poll->update($data);
        }
        return $poll;
    }

    public function delete($id)
    {
        return Poll::destroy($id);
    }

    public function deactivateAll()
    {
        return Poll::where('active', true)->update(['active' => false]);
    }

    
}
