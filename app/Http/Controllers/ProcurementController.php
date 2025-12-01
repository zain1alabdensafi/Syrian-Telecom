<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProcurementRequest;
use App\Http\Requests\UpdateProcurementRequest;
use App\Models\Procurement;
use App\Services\ProcurementService;
use App\Traits\CleanResponeTrait;
use Illuminate\Http\Request;

// app/Http/Controllers/ProcurementController.php

class ProcurementController extends Controller
{
    use CleanResponeTrait;
    protected $service;

    public function __construct(ProcurementService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
{
    try {
        
        $type = $request->query('type');
        $fromDate = $request->query('fromDate');
        $toDate = $request->query('toDate');
        $orderingOrganization = $request->query('orderingOrganization');
        $keyword = $request->query('keyword');

        $procurements = $this->service->list(
            type: $type,
            fromDate: $fromDate,
            toDate: $toDate,
            orderingOrganization: $orderingOrganization,
            keyword: $keyword
        );

        return $this->successResponse($procurements, 'تم جلب البيانات بنجاح');
    } catch (\Exception $e) {
        return $this->errorResponse('فشل في جلب البيانات.', 500, ['error' => $e->getMessage()]);
    }
}


    public function store(StoreProcurementRequest $request)
    {

        try{
        $procurement = $this->service->create($request->validated());
        return $this->successResponse($procurement,'تمت الإضافة بنجاح');
        
    } catch (\Exception $e) {
        return $this->errorResponse('فشل في الإضافة .', 500, ['error' => $e->getMessage()]);
    }
    }

    public function show($id)
    {
        try{
        $procurement = $this->service->get($id);
        return $this->successResponse($procurement,'تم جلب البيانات بنجاح');
        
    } catch (\Exception $e) {
        return $this->errorResponse('فشل في جلب البيانات.', 500, ['error' => $e->getMessage()]);
    }
    }

    public function update(UpdateProcurementRequest $request, $id)
    {
        try{
        $procurement = $this->service->update($id, $request->validated());
        return $this->successResponse($procurement,'تم التعديل بنجاح');
        
    } catch (\Exception $e) {
        return $this->errorResponse('فشل في التعديل.', 500, ['error' => $e->getMessage()]);
    }
    }

    public function destroy($id)
    {
        try{
        $this->service->delete($id);
        return $this->successResponse($procurement=null,'تم الحذف بنجاح');
        
    } catch (\Exception $e) {
        return $this->errorResponse('فشل في الحذف.', 500, ['error' => $e->getMessage()]);
    }
    }
}
