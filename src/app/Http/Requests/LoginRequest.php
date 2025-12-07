<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            "email" => ['required', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'],
            "password" => ['required']
        ];
    }

    public function messages()
    {
        return [
            'email.required' => "メールアドレスを入力してください",
            'email.regex' => "メールアドレスはメール形式で入力してください",
            'password.required' => "パスワードを入力して下さい"
        ];
    }
}
