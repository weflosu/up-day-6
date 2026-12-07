<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegRequest extends FormRequest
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
            'fullname' => 'required',
            'password' => 'required|min:8',
            'password_repeat' => 'required|min:8|same:password',
            'login' => 'required|min:8|unique:users,login',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Это поле обязательно для заполнения',
            'same' => 'Пароли не совпадают',
            'min' => 'Минимум 8 символов',
            'unique' => 'Уже занято',
        ];
    }
}
