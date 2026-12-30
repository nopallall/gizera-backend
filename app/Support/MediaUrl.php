<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class MediaUrl
{
    /**
     * Resolve a stored media path or external URL into a public URL.
     */
    public static function resolve(?string $path, string $disk = 'public'): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (self::isExternalUrl($path)) {
            return $path;
        }

        return Storage::disk($disk)->url($path);
    }

    /**
     * Determine whether the given path is an external or protocol-relative URL.
     */
    public static function isExternalUrl(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        $trimmed = trim($path);

        if (filter_var($trimmed, FILTER_VALIDATE_URL) !== false) {
            return true;
        }

        return preg_match('#^(?:https?:)?//#i', $trimmed) === 1;
    }

    /**
     * Safely delete a local media file on the given disk, ignoring external URLs.
     */
    public static function deleteIfLocal(?string $path, string $disk = 'public'): bool
    {
        if (blank($path) || self::isExternalUrl($path)) {
            return false;
        }

        $normalized = ltrim(str_replace('\\', '/', trim($path)), '/');

        if ($normalized === '' || str_contains($normalized, '..')) {
            return false;
        }

        $storage = Storage::disk($disk);

        if (! $storage->exists($normalized)) {
            return false;
        }

        return $storage->delete($normalized);
    }
}
