<?php


namespace App\Http\Controllers\Dashboard\Auth;

use App\Http\Controllers\Controller;
use App\Services\Dashboard_Auth\EmployeeAuthService;
use Illuminate\Http\Request;


class LoginController extends Controller
{
    protected $employeeAuthService;

    public function __construct(EmployeeAuthService $employeeAuthService)
    {
        $this->employeeAuthService = $employeeAuthService;
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $result = $this->employeeAuthService->login(
            $request->username,
            $request->password
        );

        return response()->json([
            'message' => $result['message'],
            'success' => $result['success'],
            'data' => $result['data']
        ], $result['success'] ? 200 : 401);
    }
}
