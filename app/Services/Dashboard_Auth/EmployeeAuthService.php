<?php
namespace App\Services\Dashboard_Auth;

use App\Repositories\Dashboard_Auth\EmployeeAuthRepository;
use Illuminate\Support\Facades\Hash;


class EmployeeAuthService
{
    protected $employeeAuthRepo;

    public function __construct(EmployeeAuthRepository $employeeAuthRepo)
    {
        $this->employeeAuthRepo = $employeeAuthRepo;
    }

    public function login(string $username, string $password): array
    {
        $user = $this->employeeAuthRepo->findByUsername($username);

        if (!$user || !Hash::check($password, $user->password)) {
            return [
                'success' => false,
                'message' => 'بيانات الدخول غير صحيحة',
                'data' => null
            ];
        }

        // السماح فقط لمن job_id != 1 (أي ليس زبون)
        if ($user->job_id == 1) {
            return [
                'success' => false,
                'message' => 'غير مصرح للزبائن بالدخول',
                'data' => null
            ];
        }

        $token = $user->createToken('dashboard_token')->plainTextToken;

        return [
            'success' => true,
            'message' => 'تم تسجيل الدخول بنجاح',
            'data' => [
                'auth_token' => $token,
                'user_id' => $user->id,
                'user_name' => $user->user_name,
                'job_id' => $user->job_id,
                'position' => $user->job_offer->position ?? null
            ]
        ];
    }
}
