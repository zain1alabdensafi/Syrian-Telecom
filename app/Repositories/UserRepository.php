<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class UserRepository
{
    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function all()
    {
        return User::query()->where('job_id','=',1)->get();
    }


    public function findByUserName(string $userName)
    {
    return User::where('user_name', $userName)->first();
    }

    public function createUser(array $data)
    {
    return User::create([
        'user_name' => $data['user_name'],
        'company_data' => $data['company_data'] ?? null,
        'job_id' => $data['job_id'] ?? 1
    ]);
    }

    public function storeFromSelfCare(array $selfCareData)
    {
    return User::updateOrCreate(
        ['scid' => $selfCareData['SCID']], // مفتاح فريد لتحديد المستخدم
        [
            'username' => $selfCareData['Username'] ?? null,
            'name' => $selfCareData['Name'] ?? null,
            't' => $selfCareData['T'] ?? null,
            'registered_at' => now(),
        ]
        );
    }

     public function create(array $data): User
    {
        return User::create($data);
    }

    // app/Repositories/UserRepository.php

public function updateUserFields(int $userId, array $data)
{
    $fieldsToUpdate = [];

    if (isset($data['job_id'])) {
        $fieldsToUpdate['job_id'] = $data['job_id'];
    }

    if (isset($data['password'])) {
        $fieldsToUpdate['password'] = Hash::make($data['password']);
    }

    if (empty($fieldsToUpdate)) {
        return false;
    }

    return User::where('id', $userId)->update($fieldsToUpdate);
}


public function deleteById(int $userId): bool
{
    return User::where('id', $userId)->delete();
}

public function updatePassword(int $userId, string $hashedPassword)
{
    return User::where('id', $userId)->update(['password' => $hashedPassword]);
}

public function findById(int $userId): ?User
{
    return User::find($userId)->makeHidden('external_customer_id');
}

public function getAllEmployees()
{
    return User::where('job_id', '!=', 1)
               ->get()
               ->makeHidden('external_customer_id');
}

 public function getAuthenticatedUser()
    {
        return Auth::user();
    }

    public function getUserProfileWithJob($userId)
    {
        return $this->user->with('job_offer')->find($userId);
    }

    public function assignPermissions(User $user, array $permissionNames): void
{
    $permissions = Permission::whereIn('name', $permissionNames)->get();
    $user->givePermissionTo($permissions);
}
}