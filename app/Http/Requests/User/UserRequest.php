<?php

namespace App\Http\Requests\User;

use App\Enum\User\Gender;
use App\Enum\User\TypeDocument;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3'],
            'surname' => ['required', 'string'],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'phone' => ['required', 'string'],
            'type_document' => ['required', 'string', Rule::enum(TypeDocument::class)],
            'n_document' => ['required', 'string'],
            'address' => ['required', 'string'],
            'avatar' => ['nullable', 'string'],
            'gender' => ['required', 'string', Rule::enum(Gender::class)],
            'password' => ['required', 'string', 'min:9'],
            'role' => ['required', 'string', Rule::exists('roles', 'name')->where('guard_name', 'api')],
        ];
    }
}
