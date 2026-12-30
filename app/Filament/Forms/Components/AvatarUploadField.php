<?php

namespace App\Filament\Forms\Components;

use App\Services\ImageOptimizationService;
use Closure;
use Filament\Forms\Components\FileUpload;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class AvatarUploadField
{
    public static function make(string $directory = 'testimonials', string $name = 'avatar'): FileUpload
    {
        $maxSizeKb = (int) config('media.avatar.max_size_kb', 2048);
        $acceptedMimes = (array) config('media.avatar.accepted_mimes', ['image/png', 'image/jpeg', 'image/webp']);
        $disk = (string) config('media.avatar.disk', 'public');

        return FileUpload::make($name)
            ->label('Foto Avatar (Opsional)')
            ->image()
            ->avatar()
            ->imageEditor()
            ->imageEditorAspectRatios(['1:1'])
            ->imagePreviewHeight('120')
            ->openable()
            ->downloadable()
            ->directory($directory)
            ->disk($disk)
            ->visibility('public')
            ->maxSize($maxSizeKb)
            ->acceptedFileTypes($acceptedMimes)
            ->rule(static function () use ($name): Closure {
                return static function (string $attribute, mixed $value, Closure $fail) use ($name): void {
                    if (! $value instanceof TemporaryUploadedFile) {
                        return;
                    }

                    try {
                        app(ImageOptimizationService::class)->validateRasterAsset(
                            filePath: $value->getRealPath(),
                            configKey: 'avatar',
                            fieldName: $name,
                            fileSizeBytes: $value->getSize(),
                            requireSquare: true,
                        );
                    } catch (ValidationException $exception) {
                        $messages = $exception->errors()[$name] ?? ['File avatar tidak valid.'];
                        $fail($messages[0]);
                    }
                };
            })
            ->validationMessages([
                'image' => 'File avatar harus berupa gambar raster yang valid.',
                'max' => 'Ukuran avatar maksimal 2 MB.',
            ])
            ->helperText('Opsional. Format: PNG, JPG, JPEG, WebP · Rasio 1:1 (persegi) · Min 100×100 px · Maks. 2 MB.');
    }
}
