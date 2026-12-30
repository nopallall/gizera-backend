<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreNewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;

class NewsletterController extends Controller
{
    /**
     * Handle public newsletter subscription idempotently.
     */
    public function store(StoreNewsletterRequest $request): JsonResponse
    {
        $email = trim(strtolower((string) $request->validated('email')));

        // Periksa apakah email sudah terdaftar sebelumnya
        $existingSubscriber = NewsletterSubscriber::query()
            ->where('email', $email)
            ->first();

        if ($existingSubscriber) {
            // Reaktivasi jika sebelumnya berstatus non-aktif
            if (! $existingSubscriber->is_active) {
                $existingSubscriber->update([
                    'is_active' => true,
                    'subscribed_at' => now(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Email Anda sudah terdaftar dalam newsletter kami.',
                'data' => [
                    'id' => $existingSubscriber->id,
                    'email' => $existingSubscriber->email,
                    'is_active' => (bool) $existingSubscriber->is_active,
                    'subscribed_at' => $existingSubscriber->subscribed_at?->toISOString(),
                ],
            ], 200);
        }

        // Tangani kemungkinan race condition dengan try-catch UniqueConstraintViolationException
        try {
            $newSubscriber = NewsletterSubscriber::create([
                'email' => $email,
                'is_active' => true,
                'subscribed_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Terima kasih telah berlangganan newsletter kami.',
                'data' => [
                    'id' => $newSubscriber->id,
                    'email' => $newSubscriber->email,
                    'is_active' => (bool) $newSubscriber->is_active,
                    'subscribed_at' => $newSubscriber->subscribed_at?->toISOString(),
                ],
            ], 201);
        } catch (UniqueConstraintViolationException) {
            $subscriber = NewsletterSubscriber::query()
                ->where('email', $email)
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'message' => 'Email Anda sudah terdaftar dalam newsletter kami.',
                'data' => [
                    'id' => $subscriber->id,
                    'email' => $subscriber->email,
                    'is_active' => (bool) $subscriber->is_active,
                    'subscribed_at' => $subscriber->subscribed_at?->toISOString(),
                ],
            ], 200);
        }
    }
}
