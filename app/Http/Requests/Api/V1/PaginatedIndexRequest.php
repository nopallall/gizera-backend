<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

abstract class PaginatedIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Shared pagination, search, and sort validation rules.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    protected function baseIndexRules(): array
    {
        return [
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'string', 'in:latest,oldest'],
        ];
    }

    /**
     * Shared custom error messages for index query parameters.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'page.integer' => 'Parameter page harus berupa bilangan bulat positif.',
            'page.min' => 'Parameter page minimal 1.',
            'per_page.integer' => 'Parameter per_page harus berupa bilangan bulat positif.',
            'per_page.min' => 'Parameter per_page minimal 1 item.',
            'per_page.max' => 'Parameter per_page tidak boleh lebih dari 50 item.',
            'search.string' => 'Kata kunci pencarian harus berupa teks.',
            'search.max' => 'Kata kunci pencarian tidak boleh lebih dari :max karakter.',
            'sort.string' => 'Parameter sort harus berupa teks.',
            'sort.in' => 'Parameter sort hanya menerima nilai "latest" atau "oldest".',
        ];
    }

    /**
     * Get validated per_page with default fallback of 10.
     */
    public function getPerPage(): int
    {
        $perPage = (int) $this->input('per_page', 10);

        return max(1, min(50, $perPage));
    }

    /**
     * Get sort direction ('asc' for oldest, 'desc' for latest).
     */
    public function getSortDirection(): string
    {
        return $this->input('sort') === 'oldest' ? 'asc' : 'desc';
    }
}
