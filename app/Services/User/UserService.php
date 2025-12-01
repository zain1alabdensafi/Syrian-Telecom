<?php

namespace App\Services\User;

use App\Repositories\BundleRepository;
use Illuminate\Support\Facades\Log;
use App\Repositories\UserRepository;
use App\Services\CompanyAuthService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService
{
    private $userRepository;
    private $companyAuthService;

    public function __construct(UserRepository $userRepository, CompanyAuthService $companyAuthService,private BundleRepository $bundleRepository)
    {
        $this->userRepository = $userRepository;
        $this->companyAuthService = $companyAuthService;
    }


public function login(array $credentials)
{
    try {
        $existingUser = $this->userRepository->findByUserName($credentials['user_name']);

        if ($existingUser && $existingUser->job_id != 1) {
            return $this->handleSpecialUser($existingUser);
        }

        $apiResponse = $this->companyAuthService->login($credentials);

        if (!$apiResponse['success']) {
            throw new \Exception($apiResponse['error'] ?? 'Authentication failed');
        }

        // معالجة بيانات الشركة وتنسيق التواريخ
        $companyData = $this->formatCompanyData($apiResponse['data']);

        $user = $existingUser ?? $this->userRepository->createUser([
            'user_name' => $credentials['user_name'],
            'company_data' => json_encode($companyData),
            'job_id' => 1
        ]);

        return response()->json([
            'success' => true,
            'message' => 'success',
            'data' => [
                'user' => $user->only(['id', 'user_name', 'job_id']),
                'company_data' => $companyData
            ]
        ]);

    } catch (\Exception $e) {
        Log::error("Login Error: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'error',
            'data' => ['error' => $e->getMessage()]
        ], 401);
    }
}

private function formatCompanyData(array $data): array
{
    return [
        'SubscriberID' => $data['SubscriberID'] ?? '',
        'ContactTeleNo' => $data['ContactTeleNo'] ?? '',
        'EffectTime' => Carbon::createFromFormat('YmdHis', $data['EffectTime'])->format('Y/m/d h:i:s A'),
        'ExpireTime' => Carbon::createFromFormat('YmdHis', $data['ExpireTime'])->format('Y/m/d h:i:s A'),
        'ChargingType' => $this->mapChargingType($data['ChargingType'] ?? ''),
        'IPAddress' => $data['IPAddress'] ?? '',
        'UserProfileID' => $data['UserProfileID'] ?? '',
        'Status' => $this->mapStatus($data['Status'] ?? 0)
    ];
}

private function mapChargingType(string $type): string
{
    return match ($type) {
        '1' => 'Offline charging',
        default => 'Unknown'
    };
}

private function mapStatus(int $status): string
{
    return match ($status) {
        0 => 'Normal',
        default => 'Unknown'
    };
}


private function handleSpecialUser($user)
{
    return response()->json([
        'token' => $user->createToken('auth_token')->plainTextToken,
        'user' => $user->only(['id', 'user_name', 'job_id']),
        'user_type' => 'special' // admin, employee, etc.
    ]);
}


public function getAvailableBundles(string $username, string $password): array
{
    return $this->bundleRepository->getBundles($username, $password);
}
public function fetchCustomerBills(string $phoneNumber): array
{
    $result = $this->bundleRepository->getCustomerBills($phoneNumber);

    if (!$result['success']) {
        return [
            'success' => false,
            'error' => $result['error'],
            'code' => $result['code']
        ];
    }

    return [
        'success' => true,
        'data' => $result['data']
    ];
}
public function getSubscriberInfo(
    string $username,
    string $password,
    string $startTime,
    string $endTime
): ?array {
    return $this->companyAuthService->fetchSubscriberData(
        $username,
        $password,
        $startTime,
        $endTime
    );
}

////////////////////////////////////////////////////////////////////////////////////////////

public function getSubscriberPackageInfo(string $username, string $password): ?array
{
    return $this->companyAuthService->fetchSubscriberPackages($username, $password);
}

public function all()
{
    
    return $this->userRepository->all();
}

    //---------------------------------------------
    //---------------Admin-------------------------
    //---------------------------------------------

    public function createEmployee(array $data): array
    {
        // (يمكنك تفعيل هذا الجزء لاحقًا عند استخدام auth)
        $authUser = auth()->user();
        if (!$authUser || $authUser->job_id !== 2) {
            return [
                'message' => 'غير مصرح لك بإضافة موظفين',
                'succeeded' => false,
                'data' => null,
            ];
        }

        if ($this->userRepository->findByUsername($data['user_name'])) {
            return [
                'message' => 'اسم المستخدم مستخدم مسبقًا',
                'succeeded' => false,
                'data' => null,
            ];
        }

        $employeeData = [
            'user_name' => $data['user_name'],
            'password' => Hash::make($data['password']),
            'job_id' => $data['job_id'],
        ];

        $user = $this->userRepository->create($employeeData);

        return [
            'message' => 'تم إنشاء الموظف بنجاح',
            'succeeded' => true,
            'data' => [
                'user_id' => $user->id,
                'user_name' => $user->user_name,
                'job_id' => $user->job_id,
            ]
        ];
    }

    public function updateUserFields(int $userId, array $data): array
{
    $updated = $this->userRepository->updateUserFields($userId, $data);

    if (!$updated) {
        return ['message' => 'فشل في التعديل', 'succeeded' => false, 'data' => null];
    }

    return [
        'message' => 'تم التعديل بنجاح',
        'succeeded' => true,
        'data' => ['user_id' => $userId] + $data
    ];
}


public function deleteEmployee(int $userId): array
{
    $deleted = $this->userRepository->deleteById($userId);

    return $deleted
        ? ['message' => 'تم حذف الموظف بنجاح', 'succeeded' => true, 'data' => null]
        : ['message' => 'فشل في حذف الموظف', 'succeeded' => false, 'data' => null];
}

public function updatePassword(int $userId, string $newPassword): array
{
    $hashed = Hash::make($newPassword);
    $updated = $this->userRepository->updatePassword($userId, $hashed);

    return $updated
        ? ['message' => 'تم تحديث كلمة المرور بنجاح', 'succeeded' => true, 'data' => null]
        : ['message' => 'فشل في تحديث كلمة المرور', 'succeeded' => false, 'data' => null];
}

public function showEmployeeById(int $userId): array
{
    $user = $this->userRepository->findById($userId);

    if (!$user || $user->job_id == 1) {
        return ['message' => 'الموظف غير موجود', 'succeeded' => false, 'data' => null];
    }

    return ['message' => 'تم جلب بيانات الموظف', 'succeeded' => true, 'data' => $user];
}

public function listEmployees(): array
{
    $employees = $this->userRepository->getAllEmployees();

    return ['message' => 'قائمة الموظفين', 'succeeded' => true, 'data' => $employees];
}

  public function getProfileData()
    {
        $user = $this->userRepository->getAuthenticatedUser();

        if (!$user) {
            return [
                'success' => false,
                'message' => 'غير مصرح بالدخول - توكن غير صالح',
                'data' => null
            ];
        }

        if ($user->job_id == 1) {
            return [
                'success' => false,
                'message' => 'غير مصرح للزبائن بالوصول لهذه الصفحة',
                'data' => null
            ];
        }

        $userData = $this->userRepository->getUserProfileWithJob($user->id);

        return [
            'success' => true,
            'message' => 'تم جلب بيانات الملف الشخصي بنجاح',
            'data' => [
                'user_id' => $userData->id,
                'full_name' => $userData->user_name,
                'job_id' => $userData->job_id,
                'role' => $userData->job_offer->position ?? 'غير محدد',
            ]
        ];
    }

    public function createEmployeeWithPermissions(array $userData, array $permissionNames)
{
    return DB::transaction(function () use ($userData, $permissionNames) {
        $userData['password'] = Hash::make($userData['password']);
        $user = $this->userRepository->create($userData);

        $this->userRepository->assignPermissions($user, $permissionNames);

        return $user;
    });
}
}


