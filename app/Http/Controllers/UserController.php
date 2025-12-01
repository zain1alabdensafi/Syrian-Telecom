<?php

namespace App\Http\Controllers;

use App\Http\Requests\BillRequest;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\StoreEmployeeRequest;
use App\Models\Log;
use App\Services\User\UserService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use App\Traits\CleanResponeTrait;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
        private $userService;
        use CleanResponeTrait;
    
        /**
         * Inject UserService into the Controller.
         *
         * @param UserService $userService
         */
        public function __construct(UserService $userService)
        {
            $this->userService = $userService;
        }
    
        /**
         * Handle the login request.
         *
         * @param Request $request
         * @return \Illuminate\Http\JsonResponse
         */
        
        public function getAllUser()
        {
            try{
                $data = $this->userService->all();
                return response()->json([
                    'message'=>'تم جلب المستخدمين بنجاح',
                    'succeeded'=>true,
                    'data'=>$data,
                    ]);
                
        }  catch (\Exception $e) {
            return response()->json([
                    'message'=>'حدث خطأ أثناء جلب المستخدمين',
                    'succeeded'=>false,
                    'data'=>null,
                    ]);
        }
        }



        public function login(LoginRequest $request)
        {
            return $this->userService->login($request->credentials());
        }


// public function index(LoginRequest $request)
// {
//     try {
//         $bundles = $this->userService->getAvailableBundles(
//             $request->input('userName'),
//             $request->input('userPswd')
//         );

//         return response()->json([
//             'success' => true,
//             'basic' => $bundles['basic'],
//             'bundles' => $bundles['bundles']
//         ]);

//     } catch (\Exception $e) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Failed to retrieve bundles',
//             'error' => $e->getMessage()
//         ], 500);
//     }
// }
// public function bills(BillRequest $request)
// {
//     $result = $this->userService->fetchCustomerBills(
//         $request->input('phon')
//     );

//     return response()->json([
//         'Responce' => [
//             'error' => $result['success'] ? 0 : 1,
//             'Erorr_Description' => $result['error'] ?? '',
//             'data' => $result['data'] ?? []
//         ]
//     ], $result['success'] ? 200 : ($result['code'] ?? 400));
// }


public function index(LoginRequest $request)
{
    try {
        $bundles = $this->userService->getAvailableBundles(
            $request->input('userName'),
            $request->input('userPswd')
        );

        return response()->json([
            'success' => true,
            'message' => 'success',
            'data' => [
                'basic' => $bundles['basic'],
                'bundles' => $bundles['bundles']
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to retrieve bundles',
            'data' => ['error' => $e->getMessage()]
        ], 500);
    }
}

public function bills(BillRequest $request)
{
    $result = $this->userService->fetchCustomerBills(
        $request->input('phon')
    );

    if ($result['success']) {
        return response()->json([
            'success' => true,
            'message' => 'success',
            'data' => $result['data'] ?? []
        ], 200);
    } else {
        return response()->json([
            'success' => false,
            'message' => $result['error'] ?? 'Failed to fetch bills',
            'data' => []
        ], $result['code'] ?? 400);
    }
}
public function show(Request $request)
{
    $request->validate([
        'userName' => 'required|string',
        'userPswd' => 'required|string',
        'StartTime' => 'required|string|regex:/^\d{14}$/', // YYYYMMDDHHMMSS
        'EndTime' => 'required|string|regex:/^\d{14}$/',
    ]);

    try {
        $data = $this->userService->getSubscriberInfo(
            $request->input('userName'),
            $request->input('userPswd'),
            $request->input('StartTime'),
            $request->input('EndTime')
        );

        return response()->json([
            'message' => 'Success',
            'succeeded' => true,
            'data' => $data
        ]);

    } catch (\Throwable $e) {
        Log::error('API Error', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'message' => $e->getMessage(),
            'succeeded' => false
        ], 500);
    }
}
/////////////////////////////////////////////////////




public function packageInfo(Request $request)
{
    $request->validate([
        'userName' => 'required|string',
        'userPswd' => 'required|string',
    ]);

    try {
        $data = $this->userService->getSubscriberPackageInfo(
            $request->input('userName'),
            $request->input('userPswd')
        );

        return response()->json([
            'message' => 'Success',
            'succeeded' => true,
            'data' => $data
        ]);
    } catch (\Throwable $e) {
        Log::error('API Error (Package Info)', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'message' => $e->getMessage(),
            'succeeded' => false
        ], 500);
    }
}

    //---------------------------------------------
    //---------------Admin-------------------------
    //---------------------------------------------

//      public function storeEmployee(StoreEmployeeRequest $request)
// {
//     $result = $this->userService->createEmployee($request->validated());

//     return response()->json([
//         'message' => $result['message'],
//         'succeeded' => $result['succeeded'],
//         'data' => $result['data'],
//     ], $result['succeeded'] ? 201 : 422);
// }

// app/Http/Controllers/UserController.php
public function createEmployeeWithPermissions(Request $request)
{
    $request->validate([
        'user_name' => 'required|string',
        'password' => 'required|string|min:6',
        'job_id' => 'required|in:3,4',
        'permissions' => 'required|array',
        'permissions.*' => 'string|exists:permissions,name',
    ]);

    try {
        $user = $this->userService->createEmployeeWithPermissions($request->only(['user_name', 'password', 'job_id']), $request->permissions);

        return $this->successResponse([$user,'message' => 'تم إنشاء الموظف بنجاح']);

    } catch (\Exception $e) {
        return $this->errorResponse('حدث خطأ أثناء إنشاء الموظف',400);
    }
}

public function update(Request $request, $userId)
{
    $request->validate([
        'job_id' => 'nullable|in:2,3,4',
        'password' => 'nullable|string|min:6|confirmed',
    ]);

    $result = $this->userService->updateUserFields($userId, $request->only('job_id', 'password'));

    return response()->json($result, $result['succeeded'] ? 200 : 422);
}


public function deleteEmployee($userId)
{
    $result = $this->userService->deleteEmployee($userId);
    return response()->json($result, $result['succeeded'] ? 200 : 404);
}

public function updatePassword(Request $request)
{
    $request->validate(['password' => 'required|string|min:6']);

    $userId = auth()->id();
    $result = $this->userService->updatePassword($userId, $request->password);

    return response()->json($result, $result['succeeded'] ? 200 : 422);
}

public function showEmployeeById($userId)
{
    $result = $this->userService->showEmployeeById($userId);
    return response()->json($result, $result['succeeded'] ? 200 : 404);
}

public function listEmployees()
{
    $result = $this->userService->listEmployees();
    return response()->json($result);
}

 public function getProfile(): JsonResponse
    {
        $response = $this->userService->getProfileData();

        return response()->json([
            'message' => $response['message'],
            'success' => $response['success'],
            'data' => $response['data']
        ], $response['success'] ? 200 : ($response['message'] == 'غير مصرح بالدخول - توكن غير صالح' ? 401 : 403));
    }

}
    