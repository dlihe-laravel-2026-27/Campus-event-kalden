<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
        // email checks these format = @example.com, @gmail.com
        return [
            'name' => ['required', 'max:2555'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            //confirmed: the form must also send password_confirmation, with the same value.
            'password' => ['required', 'min:8', 'confirmed'],
        ];
    }
}
