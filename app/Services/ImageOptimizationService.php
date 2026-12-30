<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;

class ImageOptimizationService
{
    /**
     * Validate a thumbnail image file against centralized media requirements.
     *
     * @return array{width: int, height: int, mime: string, size: int, aspect_ratio: float}
     *
     * @throws ValidationException
     */
    public function validateThumbnail(string $filePath, ?int $fileSizeBytes = null): array
    {
        if (! is_file($filePath) || ! is_readable($filePath)) {
            throw ValidationException::withMessages([
                'thumbnail' => 'File gambar tidak dapat dibaca.',
            ]);
        }

        $size = $fileSizeBytes ?? (int) filesize($filePath);
        $maxBytes = (int) config('media.thumbnail.max_size_kb', 5120) * 1024;

        if ($size > $maxBytes) {
            $maxMb = round($maxBytes / 1024 / 1024, 1);

            throw ValidationException::withMessages([
                'thumbnail' => "Ukuran file melebihi batas maksimal {$maxMb} MB sebelum kompresi.",
            ]);
        }

        $mime = $this->detectMimeType($filePath);
        $acceptedMimes = (array) config('media.thumbnail.accepted_mimes', ['image/jpeg', 'image/png', 'image/webp']);

        if (! in_array($mime, $acceptedMimes, true)) {
            throw ValidationException::withMessages([
                'thumbnail' => 'Format gambar tidak didukung. Gunakan JPG, JPEG, PNG, atau WebP yang valid.',
            ]);
        }

        $imageInfo = @getimagesize($filePath);
        if ($imageInfo === false || empty($imageInfo[0]) || empty($imageInfo[1])) {
            throw ValidationException::withMessages([
                'thumbnail' => 'File tidak dikenali sebagai gambar yang valid.',
            ]);
        }

        $width = (int) $imageInfo[0];
        $height = (int) $imageInfo[1];

        $minWidth = (int) config('media.thumbnail.min_width', 800);
        $minHeight = (int) config('media.thumbnail.min_height', 450);
        $maxWidth = (int) config('media.thumbnail.max_width', 3840);
        $maxHeight = (int) config('media.thumbnail.max_height', 2160);

        if ($width < $minWidth || $height < $minHeight) {
            throw ValidationException::withMessages([
                'thumbnail' => "Resolusi gambar ({$width} × {$height} px) terlalu kecil. Minimal {$minWidth} × {$minHeight} px.",
            ]);
        }

        if ($width > $maxWidth || $height > $maxHeight) {
            throw ValidationException::withMessages([
                'thumbnail' => "Resolusi gambar ({$width} × {$height} px) melebihi batas maksimal {$maxWidth} × {$maxHeight} px.",
            ]);
        }

        $aspectRatio = $height > 0 ? $width / $height : 0.0;
        $minRatio = (float) config('media.thumbnail.min_aspect_ratio', 1.25);
        $maxRatio = (float) config('media.thumbnail.max_aspect_ratio', 2.15);

        if ($aspectRatio < $minRatio || $aspectRatio > $maxRatio) {
            $recW = (int) config('media.thumbnail.recommended_width', 1200);
            $recH = (int) config('media.thumbnail.recommended_height', 675);

            throw ValidationException::withMessages([
                'thumbnail' => "Rasio aspek gambar ({$width} × {$height} px) tidak sesuai. Gunakan gambar lanskap dengan rasio rekomendasi 16:9 (misalnya {$recW} × {$recH} px).",
            ]);
        }

        return [
            'width' => $width,
            'height' => $height,
            'mime' => $mime,
            'size' => $size,
            'aspect_ratio' => $aspectRatio,
        ];
    }

    /**
     * Validate a raster image (logo or avatar) against centralized media config.
     * Explicitly rejects SVG and non-image files.
     *
     * @return array{width: int, height: int, mime: string, size: int, aspect_ratio: float}
     *
     * @throws ValidationException
     */
    public function validateRasterAsset(
        string $filePath,
        string $configKey,
        string $fieldName = 'file',
        ?int $fileSizeBytes = null,
        bool $requireSquare = false,
    ): array {
        if (! is_file($filePath) || ! is_readable($filePath)) {
            throw ValidationException::withMessages([
                $fieldName => 'File gambar tidak dapat dibaca.',
            ]);
        }

        $size = $fileSizeBytes ?? (int) filesize($filePath);
        $maxKb = (int) config("media.{$configKey}.max_size_kb", 2048);
        $maxBytes = $maxKb * 1024;

        if ($size > $maxBytes) {
            $maxMb = round($maxBytes / 1024 / 1024, 1);

            throw ValidationException::withMessages([
                $fieldName => "Ukuran file melebihi batas maksimal {$maxMb} MB.",
            ]);
        }

        $mime = $this->detectMimeType($filePath);
        $acceptedMimes = (array) config("media.{$configKey}.accepted_mimes", ['image/png', 'image/jpeg', 'image/webp']);

        if (! in_array($mime, $acceptedMimes, true)) {
            throw ValidationException::withMessages([
                $fieldName => 'Format file tidak didukung. Hanya PNG, JPG, JPEG, atau WebP yang valid yang diizinkan.',
            ]);
        }

        $imageInfo = @getimagesize($filePath);
        if ($imageInfo === false || empty($imageInfo[0]) || empty($imageInfo[1])) {
            throw ValidationException::withMessages([
                $fieldName => 'File tidak dikenali sebagai gambar raster yang valid.',
            ]);
        }

        $width = (int) $imageInfo[0];
        $height = (int) $imageInfo[1];
        $aspectRatio = $height > 0 ? $width / $height : 0.0;

        if ($requireSquare) {
            $minWidth = (int) config("media.{$configKey}.min_width", 100);
            $minHeight = (int) config("media.{$configKey}.min_height", 100);
            $maxWidth = (int) config("media.{$configKey}.max_width", 2048);
            $maxHeight = (int) config("media.{$configKey}.max_height", 2048);

            if ($width < $minWidth || $height < $minHeight) {
                throw ValidationException::withMessages([
                    $fieldName => "Resolusi avatar ({$width} × {$height} px) terlalu kecil. Minimal {$minWidth} × {$minHeight} px.",
                ]);
            }

            if ($width > $maxWidth || $height > $maxHeight) {
                throw ValidationException::withMessages([
                    $fieldName => "Resolusi avatar ({$width} × {$height} px) melebihi batas maksimal {$maxWidth} × {$maxHeight} px.",
                ]);
            }

            $minRatio = (float) config("media.{$configKey}.min_aspect_ratio", 0.8);
            $maxRatio = (float) config("media.{$configKey}.max_aspect_ratio", 1.25);

            if ($aspectRatio < $minRatio || $aspectRatio > $maxRatio) {
                throw ValidationException::withMessages([
                    $fieldName => "Rasio avatar ({$width} × {$height} px) harus mendekati persegi (1:1).",
                ]);
            }
        }

        return [
            'width' => $width,
            'height' => $height,
            'mime' => $mime,
            'size' => $size,
            'aspect_ratio' => $aspectRatio,
        ];
    }

    /**
     * Validate, optimize (WebP + proportional downscale), and store an uploaded thumbnail.
     *
     * @return array{
     *     path: string,
     *     disk: string,
     *     original_size: int,
     *     optimized_size: int,
     *     savings_bytes: int,
     *     savings_percent: float,
     *     width: int,
     *     height: int,
     *     mime_type: string
     * }
     */
    public function optimizeAndStore(
        UploadedFile|TemporaryUploadedFile|string $file,
        string $directory,
        ?string $disk = null,
        ?string $existingPath = null,
    ): array {
        $disk = $disk ?? (string) config('media.thumbnail.disk', 'public');
        $sourcePath = $file instanceof UploadedFile ? $file->getRealPath() : $file;

        if (! is_string($sourcePath) || ! is_file($sourcePath)) {
            throw new RuntimeException('Uploaded image file path could not be resolved.');
        }

        $originalSize = (int) filesize($sourcePath);
        $meta = $this->validateThumbnail($sourcePath, $originalSize);

        $maxOutputWidth = (int) config('media.thumbnail.max_output_width', 1600);
        $targetAspectRatio = (float) config('media.thumbnail.target_aspect_ratio', 16 / 9);
        $quality = max(1, min(100, (int) config('media.thumbnail.webp_quality', 82)));
        $preferWebp = (bool) config('media.thumbnail.prefer_webp', true) && function_exists('imagewebp');

        $sourceWidth = $meta['width'];
        $sourceHeight = $meta['height'];
        $crop = $this->calculateCenterCrop($sourceWidth, $sourceHeight, $targetAspectRatio);
        $needsCrop = $crop['needs_crop'];
        $needsResize = $crop['width'] > $maxOutputWidth;

        $targetWidth = $needsResize ? $maxOutputWidth : $crop['width'];
        $targetHeight = $needsResize
            ? max(1, (int) round($crop['height'] * ($maxOutputWidth / $crop['width'])))
            : $crop['height'];

        $tempOutputPath = tempnam(sys_get_temp_dir(), 'gizera_opt_');
        if ($tempOutputPath === false) {
            throw new RuntimeException('Unable to allocate temporary file for image optimization.');
        }

        try {
            $outputMime = $meta['mime'];
            $extension = $this->extensionForMime($outputMime);

            if ($preferWebp) {
                $gdImage = $this->createGdImage($sourcePath, $meta['mime']);
                if ($gdImage === null) {
                    throw new RuntimeException('Failed to decode uploaded image using GD.');
                }

                try {
                    if ($meta['mime'] === 'image/jpeg') {
                        $gdImage = $this->applyExifOrientation($gdImage, $sourcePath);
                        $sourceWidth = imagesx($gdImage);
                        $sourceHeight = imagesy($gdImage);
                        $crop = $this->calculateCenterCrop($sourceWidth, $sourceHeight, $targetAspectRatio);
                        $needsCrop = $crop['needs_crop'];
                        $needsResize = $crop['width'] > $maxOutputWidth;
                        $targetWidth = $needsResize ? $maxOutputWidth : $crop['width'];
                        $targetHeight = $needsResize
                            ? max(1, (int) round($crop['height'] * ($maxOutputWidth / $crop['width'])))
                            : $crop['height'];
                    }

                    $canvas = $gdImage;
                    if ($needsCrop || $needsResize) {
                        $resized = imagecreatetruecolor($targetWidth, $targetHeight);
                        if ($resized === false) {
                            throw new RuntimeException('Failed to allocate resized image canvas.');
                        }
                        imagealphablending($resized, false);
                        imagesavealpha($resized, true);
                        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                        if ($transparent !== false) {
                            imagefilledrectangle($resized, 0, 0, $targetWidth, $targetHeight, $transparent);
                        }
                        imagecopyresampled(
                            $resized,
                            $gdImage,
                            0,
                            0,
                            $crop['x'],
                            $crop['y'],
                            $targetWidth,
                            $targetHeight,
                            $crop['width'],
                            $crop['height']
                        );
                        imagedestroy($gdImage);
                        $canvas = $resized;
                    }

                    imagepalettetotruecolor($canvas);
                    imagealphablending($canvas, true);
                    imagesavealpha($canvas, true);

                    if (! imagewebp($canvas, $tempOutputPath, $quality)) {
                        throw new RuntimeException('Failed to encode image as WebP.');
                    }
                } finally {
                    if (isset($canvas) && ($canvas instanceof \GdImage)) {
                        imagedestroy($canvas);
                    }
                }

                $encodedSize = (int) filesize($tempOutputPath);

                // Avoid bloating or degrading an already-optimized WebP if no crop/resize occurred
                if ($meta['mime'] === 'image/webp' && ! $needsCrop && ! $needsResize && $encodedSize >= $originalSize) {
                    copy($sourcePath, $tempOutputPath);
                    $optimizedSize = $originalSize;
                } else {
                    $optimizedSize = $encodedSize;
                }

                $outputMime = 'image/webp';
                $extension = 'webp';
            } else {
                copy($sourcePath, $tempOutputPath);
                $optimizedSize = $originalSize;
            }

            $cleanDirectory = trim($directory, '/');
            $filename = Str::ulid()->toString().'.'.$extension;
            $storedPath = $cleanDirectory !== '' ? "{$cleanDirectory}/{$filename}" : $filename;

            $contents = file_get_contents($tempOutputPath);
            if ($contents === false) {
                throw new RuntimeException('Unable to read optimized image contents.');
            }

            $storage = Storage::disk($disk);
            if (! $storage->put($storedPath, $contents, 'public')) {
                throw new RuntimeException("Failed to store optimized image on disk [{$disk}].");
            }

            if ($existingPath && $existingPath !== $storedPath && $storage->exists($storedPath) && $storage->exists($existingPath)) {
                $storage->delete($existingPath);
            }

            $savingsBytes = max(0, $originalSize - $optimizedSize);
            $savingsPercent = $originalSize > 0
                ? round(($savingsBytes / $originalSize) * 100, 1)
                : 0.0;

            return [
                'path' => $storedPath,
                'disk' => $disk,
                'original_size' => $originalSize,
                'optimized_size' => $optimizedSize,
                'savings_bytes' => $savingsBytes,
                'savings_percent' => $savingsPercent,
                'width' => $targetWidth,
                'height' => $targetHeight,
                'mime_type' => $outputMime,
            ];
        } finally {
            if (is_file($tempOutputPath)) {
                @unlink($tempOutputPath);
            }
        }
    }

    /**
     * Compute a centered crop rectangle matching the target aspect ratio.
     * Skips cropping when the image already matches the target ratio within tolerance.
     *
     * @return array{x: int, y: int, width: int, height: int, needs_crop: bool}
     */
    protected function calculateCenterCrop(int $sourceWidth, int $sourceHeight, float $targetAspectRatio, float $tolerance = 0.02): array
    {
        $sourceRatio = $sourceHeight > 0 ? $sourceWidth / $sourceHeight : $targetAspectRatio;

        if ($targetAspectRatio <= 0 || abs($sourceRatio - $targetAspectRatio) <= $tolerance) {
            return [
                'x' => 0,
                'y' => 0,
                'width' => $sourceWidth,
                'height' => $sourceHeight,
                'needs_crop' => false,
            ];
        }

        if ($sourceRatio > $targetAspectRatio) {
            $cropWidth = max(1, (int) round($sourceHeight * $targetAspectRatio));
            $cropHeight = $sourceHeight;
            $cropX = max(0, (int) floor(($sourceWidth - $cropWidth) / 2));
            $cropY = 0;
        } else {
            $cropWidth = $sourceWidth;
            $cropHeight = max(1, (int) round($sourceWidth / $targetAspectRatio));
            $cropX = 0;
            $cropY = max(0, (int) floor(($sourceHeight - $cropHeight) / 2));
        }

        return [
            'x' => $cropX,
            'y' => $cropY,
            'width' => $cropWidth,
            'height' => $cropHeight,
            'needs_crop' => $cropWidth !== $sourceWidth || $cropHeight !== $sourceHeight,
        ];
    }

    protected function detectMimeType(string $filePath): string
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detected = $finfo->file($filePath);

        return is_string($detected) ? $detected : 'application/octet-stream';
    }

    protected function createGdImage(string $filePath, string $mime): ?\GdImage
    {
        $image = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($filePath),
            'image/png' => @imagecreatefrompng($filePath),
            'image/webp' => @imagecreatefromwebp($filePath),
            default => false,
        };

        return $image instanceof \GdImage ? $image : null;
    }

    protected function applyExifOrientation(\GdImage $image, string $filePath): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($filePath);
        $orientation = is_array($exif) ? ($exif['Orientation'] ?? null) : null;

        $angle = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = imagerotate($image, $angle, 0);
        if ($rotated instanceof \GdImage) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    protected function extensionForMime(string $mime): string
    {
        return match ($mime) {
            'image/webp' => 'webp',
            'image/png' => 'png',
            default => 'jpg',
        };
    }
}
