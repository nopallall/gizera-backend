<?php

namespace App\Filament\Forms\Components;

use App\Models\Concerns\CleansUpMediaFiles;
use App\Services\ImageOptimizationService;
use App\Support\MediaUrl;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ThumbnailUploadField
{
    public static function make(string $directory, string $name = 'thumbnail'): FileUpload
    {
        $maxSizeKb = (int) config('media.thumbnail.max_size_kb', 5120);
        $acceptedMimes = (array) config('media.thumbnail.accepted_mimes', ['image/jpeg', 'image/png', 'image/webp']);
        $minWidth = (int) config('media.thumbnail.min_width', 800);
        $minHeight = (int) config('media.thumbnail.min_height', 450);
        $maxWidth = (int) config('media.thumbnail.max_width', 3840);
        $maxHeight = (int) config('media.thumbnail.max_height', 2160);
        $recWidth = (int) config('media.thumbnail.recommended_width', 1200);
        $recHeight = (int) config('media.thumbnail.recommended_height', 675);
        $disk = (string) config('media.thumbnail.disk', 'public');

        return FileUpload::make($name)
            ->label('Thumbnail Utama')
            ->image()
            ->imageEditor()
            ->imageEditorAspectRatios([
                '16:9',
                '4:3',
            ])
            ->imagePreviewHeight('220')
            ->openable()
            ->downloadable()
            ->directory($directory)
            ->disk($disk)
            ->visibility('public')
            ->maxSize($maxSizeKb)
            ->acceptedFileTypes($acceptedMimes)
            ->rule(static function (): Closure {
                return static function (string $attribute, mixed $value, Closure $fail): void {
                    if (! $value instanceof TemporaryUploadedFile) {
                        return;
                    }

                    try {
                        app(ImageOptimizationService::class)->validateThumbnail(
                            $value->getRealPath(),
                            $value->getSize(),
                        );
                    } catch (ValidationException $exception) {
                        $messages = $exception->errors()['thumbnail'] ?? ['Gambar thumbnail tidak valid.'];
                        $fail($messages[0]);
                    }
                };
            })
            ->saveUploadedFileUsing(static function (FileUpload $component, TemporaryUploadedFile $file, ?Model $record) use ($directory, $disk): string {
                $existingPath = $record?->getAttribute($component->getName());
                $cleansUpOnModelUpdate = $record !== null
                    && in_array(CleansUpMediaFiles::class, class_uses_recursive($record), true);

                $result = app(ImageOptimizationService::class)->optimizeAndStore(
                    file: $file,
                    directory: $directory,
                    disk: $disk,
                    // Defer deleting the old file to CleansUpMediaFiles::updated + afterCommit
                    // so the previous asset stays intact if the DB save or transaction fails.
                    existingPath: (! $cleansUpOnModelUpdate && is_string($existingPath)) ? $existingPath : null,
                );

                // Prevent the newly stored file from becoming an orphan if the
                // surrounding DB transaction (e.g. Filament Create/Edit) rolls back.
                $connection = DB::connection($record?->getConnectionName());
                if ($connection->transactionLevel() > 0) {
                    $newPath = $result['path'];
                    $connection->afterRollBack(static function () use ($newPath, $disk): void {
                        MediaUrl::deleteIfLocal($newPath, $disk);
                    });
                }

                $originalKb = number_format($result['original_size'] / 1024, 1);
                $optimizedKb = number_format($result['optimized_size'] / 1024, 1);

                Notification::make()
                    ->title('Thumbnail dioptimalkan ke WebP')
                    ->body("Ukuran awal {$originalKb} KB → {$optimizedKb} KB (hemat {$result['savings_percent']}%, {$result['width']}×{$result['height']} px).")
                    ->success()
                    ->send();

                return $result['path'];
            })
            ->validationMessages([
                'image' => 'File thumbnail harus berupa gambar yang valid.',
                'max' => 'Ukuran thumbnail maksimal 5 MB sebelum kompresi.',
            ])
            ->helperText(
                "Format: JPG, JPEG, PNG, WebP · Rasio rekomendasi: 16:9 · Resolusi rekomendasi: {$recWidth} × {$recHeight} px · Min: {$minWidth} × {$minHeight} px · Maks: {$maxWidth} × {$maxHeight} px · Maks ukuran: 5 MB (otomatis dikonversi ke WebP)."
            )
            ->getUploadedFileUsing(static function (FileUpload $component, string $file, string|array|null $storedFileNames) use ($disk): ?array {
                if (blank($file)) {
                    return null;
                }

                $storage = $component->getDisk();

                $size = 0;
                $type = null;

                try {
                    if ($storage->exists($file)) {
                        $size = $storage->size($file);
                        $type = $storage->mimeType($file);
                    }
                } catch (\Throwable) {
                    // File may be on disk without metadata lookup support
                }

                $url = MediaUrl::resolve($file, $disk);
                if ($url === null) {
                    return null;
                }

                return [
                    'name' => ($component->isMultiple() ? ($storedFileNames[$file] ?? null) : $storedFileNames) ?? basename($file),
                    'size' => $size,
                    'type' => $type,
                    'url' => $url,
                ];
            });
    }
}
