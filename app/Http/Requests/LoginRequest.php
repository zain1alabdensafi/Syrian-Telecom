<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use SebastianBergmann\Type\TrueType;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'userName' => 'required|string', // تغيير من user_name إلى userName
            'userPswd' => 'required|string'  // تغيير من password إلى userPswd
        ];
    }

    public function credentials()
    {
        return [
            'user_name' => $this->input('userName'), // تحويل userName إلى user_name
            'password' => $this->input('userPswd')    // تحويل userPswd إلى password
        ];
    }

}
