<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    /**
     * Handle public contact form submission.
     */
    public function store(StoreContactRequest $request): JsonResponse
    {
        $validated = $request->validated();

        // Normalisasi service ke nama resmi bahasa Indonesia jika input dalam format bahasa Inggris
        if (isset($validated['service']) && isset(StoreContactRequest::ENGLISH_SERVICES[$validated['service']])) {
            $validated['service'] = StoreContactRequest::ENGLISH_SERVICES[$validated['service']];
        }

        // Sanitasi dasar teks input (tanpa IP dan user-agent sesuai batasan privasi)
        $cleanData = [
            'name' => trim(strip_tags((string) $validated['name'])),
            'email' => trim(strtolower((string) $validated['email'])),
            'company' => isset($validated['company']) && filled($validated['company'])
                ? trim(strip_tags((string) $validated['company']))
                : null,
            'phone' => isset($validated['phone']) && filled($validated['phone'])
                ? trim(strip_tags((string) $validated['phone']))
                : null,
            'service' => isset($validated['service']) && filled($validated['service'])
                ? trim(strip_tags((string) $validated['service']))
                : null,
            'message' => trim(strip_tags((string) $validated['message'])),
        ];

        $contactMessage = ContactMessage::create($cleanData);

        return response()->json([
            'success' => true,
            'message' => 'Pesan Anda berhasil dikirim. Tim Gizera akan segera menghubungi Anda.',
            'data' => [
                'id' => $contactMessage->id,
                'name' => $contactMessage->name,
                'email' => $contactMessage->email,
                'company' => $contactMessage->company,
                'phone' => $contactMessage->phone,
                'service' => $contactMessage->service,
                'message' => $contactMessage->message,
                'created_at' => $contactMessage->created_at?->toISOString(),
            ],
        ], 201);
    }
}
