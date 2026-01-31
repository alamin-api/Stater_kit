<?php
namespace App\Http\Requests\User;

use App\Http\Requests\BaseRequest;

class StoreUserRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'    => 'required|string|max:50',
            'last_name'     => 'required|string|max:50',
            'email'         => 'required|email:rfc,dns|unique:users,email',
            'role'          => 'required|string|in:recruiter,user',
            'password'      => 'required|string|min:6|confirmed',

            'term_accept'   => 'required_if:role,user|boolean',
            'policy_accept' => 'required_if:role,user|boolean',
        ];
    }
}
