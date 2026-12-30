<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    /**
     * 7 pilihan layanan resmi sesuai dokumen integrasi frontend.
     */
    public const array OFFICIAL_SERVICES = [
        'Konsultan IT & Tata Kelola',
        'Transformasi Digital & Cloud',
        'Rekayasa Perangkat Lunak',
        'Infrastruktur & Jaringan IT',
        'Human Capital & Alih Daya',
        'Audit Sistem & Keamanan Siber',
        'Konsultasi Umum',
    ];

    /**
     * Pemetaan layanan dalam bahasa Inggris ke label resmi bahasa Indonesia.
     */
    public const array ENGLISH_SERVICES = [
        'Growth Consulting' => 'Konsultan IT & Tata Kelola',
        'Financial Advisory' => 'Transformasi Digital & Cloud',
        'Business Strategy' => 'Rekayasa Perangkat Lunak',
        'Operational Excellence' => 'Infrastruktur & Jaringan IT',
        'Market Expansion' => 'Human Capital & Alih Daya',
        'Leadership Advisory' => 'Audit Sistem & Keamanan Siber',
        'General Inquiry' => 'Konsultasi Umum',
    ];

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
        $allowedServices = array_merge(self::OFFICIAL_SERVICES, array_keys(self::ENGLISH_SERVICES));

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'service' => ['nullable', 'string', Rule::in($allowedServices)],
            'message' => ['required', 'string', 'max:5000'],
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
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.string' => 'Nama lengkap harus berupa teks.',
            'name.max' => 'Nama lengkap tidak boleh lebih dari :max karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.string' => 'Alamat email harus berupa teks.',
            'email.max' => 'Alamat email tidak boleh lebih dari :max karakter.',
            'company.string' => 'Nama perusahaan harus berupa teks.',
            'company.max' => 'Nama perusahaan tidak boleh lebih dari :max karakter.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon tidak boleh lebih dari :max karakter.',
            'service.in' => 'Pilihan layanan tidak valid. Silakan pilih dari 7 layanan resmi yang tersedia.',
            'message.required' => 'Pesan wajib diisi.',
            'message.string' => 'Pesan harus berupa teks.',
            'message.max' => 'Pesan tidak boleh lebih dari :max karakter.',
        ];
    }
}
