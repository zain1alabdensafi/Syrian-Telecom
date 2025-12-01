<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SelfCareService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SelfCareController extends Controller
{
    protected $selfCareService;

    public function __construct(SelfCareService $selfCareService)
    {
        $this->selfCareService = $selfCareService;
    }

    public function login(Request $request)
{
    $validated = $request->validate([
        'username_SCID' => 'required|string',
        'password_SCID' => 'required|string',
    ]);

    $result = $this->selfCareService->loginWithSelfCareAPI(
        $validated['username_SCID'],
        $validated['password_SCID']
    );

    return response()->json($result, $result['success'] ? 200 : 401);
}




public function showServices(Request $request)
{
    $contractId = $request->input('contractId');
    $authToken = $request->input('authToken');

    if (!$contractId || !$authToken) {
        return response()->json(['error' => 'contractId و authToken مطلوبين'], 400);
    }

    $services = $this->selfCareService->getServicesWithNames($contractId, $authToken);

    return response()->json($services);
}
// app/Http/Controllers/SelfCareController.php

// public function showBills(Request $request)
// {
//     $customerId = $request->input('customerID');
//     $authToken = $request->input('authToken');

//     if (!$customerId || !$authToken) {
//         return response()->json(['error' => 'customerId و authToken مطلوبين'], 400);
//     }

//     $bills = $this->selfCareService->getFormattedBills($customerId, $authToken);

//     return response()->json($bills);
// }
public function showBills(Request $request)
{
    $customerId = $request->input('customerID');
    $authToken = $request->input('authToken');
    $contractId = $request->input('contractId');

    if (!$customerId || !$authToken || !$contractId) {
        return response()->json(['error' => 'customerID و authToken و contractId مطلوبين'], 400);
    }

    $bills = $this->selfCareService->getFormattedBills($customerId, $authToken, $contractId);

    return response()->json($bills);
}



public function store(Request $request)
{
    $validated = $request->validate([
        'job_id' => 'required|exists:job_offers,id',
        'user_name' => 'required|string|unique:users,user_name',
        'password' => 'required|string|min:6',
    ]);

    $user = User::create([
        'job_id' => $validated['job_id'],
        'user_name' => $validated['user_name'],
        'password' => Hash::make($validated['password']),
    ]);

    return response()->json([
        'message' => 'تم إنشاء المستخدم بنجاح',
        'user' => $user
    ], 201);
}


}
