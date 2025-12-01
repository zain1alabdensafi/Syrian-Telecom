<?php
namespace App\Repositories\Dashboard_Auth;

use App\Models\User;

class EmployeeAuthRepository
{
    public function findByUsername(string $username): ?User
    {
        return User::where('user_name', $username)->first();
    }
}
