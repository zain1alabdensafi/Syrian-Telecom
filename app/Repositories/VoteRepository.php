<?php


namespace App\Repositories;

use App\Models\Vote;

class VoteRepository
{
    public function hasVoted($pollId, $deviceId)
    {
        return Vote::where('poll_id', $pollId)
            ->where('device_id', $deviceId)
            ->exists();
    }

    public function create(array $data)
    {
        return Vote::create($data);
    }

    public function countVotesByOption($pollId)
    {
        return Vote::where('poll_id', $pollId)
            ->selectRaw('selected_option, COUNT(*) as votes')
            ->groupBy('selected_option')
            ->get();
    }
}
