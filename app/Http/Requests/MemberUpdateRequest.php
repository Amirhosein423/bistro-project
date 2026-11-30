<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MemberUpdateRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'given_name'  => 'sometimes|required|string|max:255',
            'family_name' => 'sometimes|required|string|max:255',
            'phone'       => ['sometimes', 'required', 'string', 'max:255', Rule::unique('members', 'phone')->ignore($this->route('member'))],
            'email'       => ['sometimes', 'required', 'email', 'max:255', Rule::unique('members', 'email')->ignore($this->route('member'))],
            'password'    => 'sometimes|required|min:6',
            'role'        => 'sometimes|required|in:admin,customer',
        ];
    }
}
