<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\DefaultFormRequest;

class LoginRequest extends DefaultFormRequest
{
    public function rules()
    {
        return [
            'email' => 'required',
            'password' => 'required'
        ];
    }
}
