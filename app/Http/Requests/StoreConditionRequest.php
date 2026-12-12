<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreConditionRequest extends FormRequest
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
            'energy' => ['required', 'integer', 'min:1', 'max:10'],
            'stress' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }

    /**
     * Get custom validation messages for the request.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'energy.required' => 'Skor energi wajib diisi.',
            'energy.integer' => 'Skor energi harus berupa angka bulat.',
            'energy.min' => 'Skor energi minimal 1.',
            'energy.max' => 'Skor energi maksimal 10.',
            'stress.required' => 'Skor stres wajib diisi.',
            'stress.integer' => 'Skor stres harus berupa angka bulat.',
            'stress.min' => 'Skor stres minimal 1.',
            'stress.max' => 'Skor stres maksimal 10.',
        ];
    }
}
