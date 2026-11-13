<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ArticleIndexRequest extends FormRequest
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
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'string', 'in:latest,oldest'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'per_page.max' => 'Parameter per_page tidak boleh lebih dari 50 item.',
            'per_page.integer' => 'Parameter per_page harus berupa bilangan bulat positif.',
            'sort.in' => 'Parameter sort hanya menerima nilai "latest" atau "oldest".',
            'search.max' => 'Kata kunci pencarian tidak boleh lebih dari :max karakter.',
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
