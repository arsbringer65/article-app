<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'firstname' => 'required|min:3|string',
            'middlename' => 'nullable|min:3|string',
            'lastname' => 'required|min:3|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:8',
            'province'=> 'required|string',
            'city'=> 'required|string',
        ];
    }
}
