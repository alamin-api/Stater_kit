<?php
namespace App\Http\Requests\User;

use App\Http\Requests\BaseRequest;

class UpdateUserRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'        => 'nullable|string|max:50',
            'last_name'         => 'nullable|string|max:50',
            'phone'             => 'nullable|string|max:30',

            'current_job_title' => 'nullable|string|max:100',
            'department'        => 'nullable|string|max:100',

            'timezone'          => 'nullable|string|max:50',
            'language'          => 'nullable|string|in:en,de', //German (Deutsch)

            'avatar_path'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:20480', // 20MB
        ];
    }
}
