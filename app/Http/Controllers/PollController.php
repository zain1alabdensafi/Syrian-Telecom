<?php


namespace App\Http\Controllers;

use App\Http\Requests\StorePollRequest;
use App\Http\Requests\UpdatePollRequest;
use App\Http\Requests\VoteRequest;
use App\Services\PollService;
use App\Traits\CleanResponeTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PollController extends Controller
{
    use CleanResponeTrait;

    protected $service;

    public function __construct(PollService $service)
    {
        $this->service = $service;
    }

    public function getActivePoll()
{
    
    $poll = $this->service->getActivePoll();
    
    $lang = request()->get('lang');

    if (!$poll) {
        return $this->errorResponse('لا يوجد استطلاع نشط حاليًا.', 404);
    }

    return $this->successResponse([
        'id' => $poll->id,
        'question' => $lang
            ? $poll->getTranslation('question', $lang)
            : $poll->getTranslations('question'),
        'options' => $poll->options,
        'active' => $poll->active,
    ], 'الاستطلاع النشط');
}


    public function vote(VoteRequest $request)
{
    try {
        $vote = $this->service->vote(
            $request->poll_id,
            $request->option,
            $request->device_id
        );

        return $this->successResponse($vote, 'تم التصويت بنجاح.');
    } catch (ValidationException $e) {
        return $this->errorResponse('فشل التحقق من التصويت.', 422, $e->errors());
    } catch (\Exception $e) {
        return $this->errorResponse('فشل في إرسال التصويت.', 500, ['error' => $e->getMessage()]);
    }
}


    public function results($pollId)
    {
        try {
            $results = $this->service->getResults($pollId);
            return $this->successResponse($results, 'نتائج التصويت');
        } catch (\Exception $e) {
            return $this->errorResponse('تعذر تحميل النتائج.', 500, ['error' => $e->getMessage()]);
        }
    }

        public function index()
    {
        $polls = $this->service->getAllPolls();
        $lang = request()->get('lang');

        return $this->successResponse(
            $polls->map(function ($poll) use ($lang) {
                return [
                    'id' => $poll->id,
                    'question' => $lang
                        ? $poll->getTranslation('question', $lang)
                        : $poll->getTranslations('question'),
                    'options' => $poll->options,
                    'active' => $poll->active,
                ];
            }),
            'قائمة الاستطلاعات'
        );
}


    public function show($id)
    {
        $poll = $this->service->getPollById($id);
        $lang = request()->get('lang');
        if (!$poll) {
            return $this->errorResponse('الاستطلاع غير موجود.', 404);
        }
        return $this->successResponse([
        'id' => $poll->id,
         'question' => $lang
            ? $poll->getTranslation('question', $lang)
            : $poll->getTranslations('question'),
        'options' => $poll->options,
        'active' => $poll->active,
        ]);

    }

public function store(StorePollRequest $request)
{
    try {
        $data = $request->only('question', 'options', 'active');

        if (isset($data['active'])) {
            $data['active'] = filter_var($data['active'], FILTER_VALIDATE_BOOLEAN);
        }

        $poll = $this->service->create($data);
        return $this->successResponse($poll, 'تم إنشاء الاستطلاع بنجاح.');
    } catch (\Exception $e) {
        return $this->errorResponse('فشل في إنشاء الاستطلاع.', 500, ['error' => $e->getMessage()]);
    }
}






public function update(UpdatePollRequest $request, $id)
{
    try {
        $data = $request->only('question', 'options', 'active');

        // لا حاجة لـ json_encode بسبب Spatie Translatable
        if (isset($data['active'])) {
            $data['active'] = filter_var($data['active'], FILTER_VALIDATE_BOOLEAN);
        }

        $poll = $this->service->update($id, $data);

        if (!$poll) {
            return $this->errorResponse('الاستطلاع غير موجود.', 404);
        }

        return $this->successResponse($poll, 'تم تعديل الاستطلاع.');
    } catch (\Exception $e) {
        return $this->errorResponse('فشل في تعديل الاستطلاع.', 500, ['error' => $e->getMessage()]);
    }
}



    public function destroy($id)
    {
        try {
            $deleted = $this->service->delete($id);
            if (!$deleted) {
                return $this->errorResponse('الاستطلاع غير موجود.', 404);
            }
            return $this->successResponse([], 'تم حذف الاستطلاع.');
        } catch (\Exception $e) {
            return $this->errorResponse('فشل في حذف الاستطلاع.', 500, ['error' => $e->getMessage()]);
        }
    }

}
