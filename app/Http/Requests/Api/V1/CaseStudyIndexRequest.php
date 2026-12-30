<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;

class CaseStudyIndexRequest extends PaginatedIndexRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge($this->baseIndexRules(), [
            'industry' => ['nullable', 'string', 'max:100'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);
    }

    /**
     * Custom error messages for case study / portfolio query parameters.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'industry.string' => 'Parameter industry harus berupa teks.',
            'industry.max' => 'Parameter industry tidak boleh lebih dari :max karakter.',
            'limit.max' => 'Parameter limit tidak boleh lebih dari 50 item.',
            'limit.min' => 'Parameter limit minimal 1 item.',
            'limit.integer' => 'Parameter limit harus berupa bilangan bulat positif.',
        ]);
    }

    /**
     * Get validated per_page or limit with default fallback of 10.
     */
    public function getPerPage(): int
    {
        if ($this->filled('per_page')) {
            return parent::getPerPage();
        }

        if ($this->filled('limit')) {
            $limit = (int) $this->input('limit');

            return max(1, min(50, $limit));
        }

        return 10;
    }
}
