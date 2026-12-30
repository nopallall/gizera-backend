<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;

class ArticleIndexRequest extends PaginatedIndexRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge($this->baseIndexRules(), [
            'category' => ['nullable', 'string', 'max:100'],
        ]);
    }

    /**
     * Custom error messages for article query parameters.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'category.string' => 'Parameter category harus berupa teks.',
            'category.max' => 'Parameter category tidak boleh lebih dari :max karakter.',
        ]);
    }
}
