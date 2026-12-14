<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PlanTasksRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize the description before validation.
     */
    protected function prepareForValidation(): void
    {
        $description = $this->input('ai_description', $this->input('description'));

        if (is_string($description)) {
            $this->merge([
                'description' => trim($description),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'max:5000'],
            'context' => ['nullable', 'in:ai,task-create'],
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
            'description.required' => 'Ceritakan dulu tugas yang ingin kamu rencanakan.',
            'description.string' => 'Deskripsi tugas harus berupa teks.',
            'description.max' => 'Deskripsi tugas maksimal 5000 karakter.',
        ];
    }
}
