<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:254'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-\(\)]{7,20}$/'],
            'comment' => ['required', 'string', 'min:5', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Укажите имя.',
            'name.min' => 'Имя должно быть не короче 2 символов.',
            'email.required' => 'Укажите email.',
            'email.email' => 'Некорректный формат email.',
            'phone.required' => 'Укажите телефон.',
            'phone.regex' => 'Некорректный формат телефона. Пример: +7 900 123-45-67.',
            'comment.required' => 'Напишите комментарий.',
            'comment.min' => 'Комментарий должен быть не короче 5 символов.',
            'comment.max' => 'Комментарий слишком длинный (максимум 5000 символов).',
        ];
    }

    /**
     * Санитизация входных данных до валидации.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->name) ? trim(strip_tags($this->name)) : $this->name,
            'email' => is_string($this->email) ? trim(mb_strtolower($this->email)) : $this->email,
            'phone' => is_string($this->phone) ? trim($this->phone) : $this->phone,
            'comment' => is_string($this->comment) ? trim(strip_tags($this->comment)) : $this->comment,
        ]);
    }
}
