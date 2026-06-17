<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequests extends FormRequest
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
            'name' => 'required | min:2|max:50|',
            'email' => ['required', 'min:5', 'max:50', 'email', 'unique:messages,email'],
            'message' => 'required',  'min:5', 'max:1000',
        ];
    }

    public function messages():array{
        return[
            'name.required' => 'Будьласка введіть ваше ім\'я',
            'email.required' => 'Будьласка введіть вашу електронну пошту',
            'message.required' => 'Будьласка введіть ваше повідомлення',
            'name.min' => 'Будьласка введіть ваше ім\'я не менше 2 символів',
            'email.email' => 'Будьласка введіть коректну електронну пошту',
            'email.unique' => 'Ця електронна пошта вже була використана',
        ];
    }

}
