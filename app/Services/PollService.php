<?php

namespace App\Services;

use App\Repositories\PollRepository;
use App\Repositories\VoteRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PollService
{
    protected $pollRepo;
    protected $voteRepo;

    public function __construct(PollRepository $pollRepo, VoteRepository $voteRepo)
    {
        $this->pollRepo = $pollRepo;
        $this->voteRepo = $voteRepo;
    }

    public function getActivePoll()
    {
        return $this->pollRepo->getActivePoll();
    }

    public function vote($pollId, $option, $deviceId)
    {
        $poll = $this->pollRepo->find($pollId);

        if (!$poll || !$poll->active) {
            throw ValidationException::withMessages(['poll_id' => 'الاستطلاع غير متاح أو غير موجود.']);
        }

        if (!in_array($option, $poll->options)) {
            throw ValidationException::withMessages(['option' => 'الخيار المحدد غير موجود في هذا الاستطلاع.']);
        }

        if ($this->voteRepo->hasVoted($pollId, $deviceId)) {
            throw ValidationException::withMessages(['device_id' => 'لقد قمت بالتصويت مسبقًا.']);
        }

        return $this->voteRepo->create([
            'poll_id' => $pollId,
            'selected_option' => $option,
            'device_id' => $deviceId,
        ]);
    }

    public function getResults($pollId)
    {
        $results = $this->voteRepo->countVotesByOption($pollId);
        $total = $results->sum('votes');

        return $results->map(function ($item) use ($total) {
            return [
                'option' => $item->selected_option,
                'votes' => $item->votes,
                'percentage' => round(($item->votes / max($total, 1)) * 100, 2),
            ];
        });
    }


    public function create(array $data)
    {
        // إذا تم إنشاء استطلاع نشط، قم بإلغاء تنشيط الكل أولاً
        if (!empty($data['active']) && $data['active']) {
            $this->pollRepo->deactivateAll();
        }

        return $this->pollRepo->create($data);
    }

    public function update($id, array $data)
    {
        if (!empty($data['active']) && $data['active']) {
            $this->pollRepo->deactivateAll();
        }

        return $this->pollRepo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->pollRepo->delete($id);
    }

    public function getAllPolls()
    {
        return $this->pollRepo->all();
    }

    public function getPollById($id)
    {
        return $this->pollRepo->find($id);
    }

}
