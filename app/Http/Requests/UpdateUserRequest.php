<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role' => ['required', Rule::in(['admin', 'pic', 'asisten lab', 'calon asisten'])],
            'lab_id' => ['required', 'exists:labs,lab_id'],
            'password' => ['required', 'string', 'min:6'],
        ];
    }
}
