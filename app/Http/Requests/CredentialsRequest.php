<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class CredentialsRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->email)) {
            $this->merge(['email' => Str::lower(trim($this->email))]);
        }
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        $rules = ['email' => ['bail', 'required', 'string', 'max:254', 'email']];
        if ($this->routeIs('register')) {
            $rules['email'][] = 'unique:users,email';
        }

        if (! $this->routeIs('password.email')) {
            $rules['password'] = ['required', 'string', 'min:8', 'max:72'];
        }

        if ($this->routeIs('password.update')) {
            unset($rules['email']);
            $rules['password_confirmation'] = ['required', 'string', 'same:password'];
        }

        return $rules;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'email.unique' => 'Этот адрес уже зарегистрирован. Войдите в аккаунт.',
            'email.*' => 'Укажите корректный адрес почты.',
            'password_confirmation.*' => 'Пароли не совпадают.',
            'password.*' => 'Введите пароль от 8 до 72 символов.',
        ];
    }
}
