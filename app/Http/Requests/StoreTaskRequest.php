<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize checkbox and dynamic subtask input before validation.
     */
    protected function prepareForValidation(): void
    {
        $rawSubtasks = $this->input('subtasks');
        $rawSubtasks = is_array($rawSubtasks) ? $rawSubtasks : [];

        $subtasks = collect($rawSubtasks)
            ->filter(function (mixed $subtask): bool {
                if (! is_array($subtask)) {
                    return false;
                }

                $hasID = isset($subtask['id']) && $subtask['id'] !== '';
                $hasTitle = trim((string) ($subtask['title'] ?? '')) !== '';

                return $hasID || $hasTitle;
            })
            ->map(function (array $subtask): array {
                $id = $subtask['id'] ?? null;
                $id = is_numeric($id) && (int) $id > 0 ? (int) $id : null;

                return [
                    'id' => $id,
                    'title' => trim((string) ($subtask['title'] ?? '')),
                    'is_important' => filter_var($subtask['is_important'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'is_urgent' => filter_var($subtask['is_urgent'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ];
            })
            ->values()
            ->all();

        $hasDeadline = $this->boolean('has_deadline');

        $this->merge([
            'has_deadline' => $hasDeadline,
            'deadline' => $hasDeadline ? $this->input('deadline') : null,
            'is_important' => $this->boolean('is_important'),
            'is_urgent' => $this->boolean('is_urgent'),
            'subtasks' => $subtasks,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'start_date' => ['nullable', 'date'],
            'has_deadline' => ['boolean'],
            'deadline' => array_values(array_filter([
                'nullable',
                'date',
                $this->boolean('has_deadline') ? 'required' : null,
                $this->filled('start_date') ? 'after_or_equal:start_date' : null,
            ])),
            'is_important' => ['boolean'],
            'is_urgent' => ['boolean'],
            'subtasks' => ['array', 'max:50'],
            'subtasks.*.id' => ['nullable', 'integer', 'min:1'],
            'subtasks.*.title' => ['required', 'string', 'max:255'],
            'subtasks.*.is_important' => ['boolean'],
            'subtasks.*.is_urgent' => ['boolean'],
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
            'title.required' => 'Judul tugas wajib diisi.',
            'title.max' => 'Judul tugas maksimal 255 karakter.',
            'description.max' => 'Deskripsi maksimal 5000 karakter.',
            'start_date.date' => 'Tanggal mulai harus berupa tanggal yang valid.',
            'deadline.date' => 'Tanggal tenggat harus berupa tanggal yang valid.',
            'deadline.required' => 'Tanggal tenggat wajib diisi kalau kamu mencentang Sampai.',
            'deadline.after_or_equal' => 'Tanggal tenggat tidak boleh sebelum tanggal mulai.',
            'subtasks.array' => 'Data subtugas tidak valid.',
            'subtasks.max' => 'Maksimal 50 subtugas dalam satu tugas.',
            'subtasks.*.id.integer' => 'ID subtugas tidak valid.',
            'subtasks.*.title.required' => 'Judul subtugas wajib diisi.',
            'subtasks.*.title.max' => 'Judul subtugas maksimal 255 karakter.',
        ];
    }
}
