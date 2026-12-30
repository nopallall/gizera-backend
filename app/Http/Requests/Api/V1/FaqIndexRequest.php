<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class FaqIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'category' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * Custom error messages for FAQ query parameters.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category.string' => 'Parameter category harus berupa teks.',
            'category.max' => 'Parameter category tidak boleh lebih dari :max karakter.',
        ];
    }
}
