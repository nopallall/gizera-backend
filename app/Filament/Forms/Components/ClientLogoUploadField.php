<?php

namespace App\Filament\Forms\Components;

use App\Services\ImageOptimizationService;
use Closure;
use Filament\Forms\Components\FileUpload;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ClientLogoUploadField
{
    public static function make(string $directory = 'clients', string $name = 'logo'): FileUpload
    {
        $maxSizeKb = (int) config('media.logo.max_size_kb', 2048);
        $acceptedMimes = (array) config('media.logo.accepted_mimes', ['image/png', 'image/jpeg', 'image/webp']);
        $disk = (string) config('media.logo.disk', 'public');

        return FileUpload::make($name)
            ->label('Logo Klien')
            ->image()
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
                            configKey: 'logo',
                            fieldName: $name,
                            fileSizeBytes: $value->getSize(),
                            requireSquare: false,
                        );
                    } catch (ValidationException $exception) {
                        $messages = $exception->errors()[$name] ?? ['File logo tidak valid.'];
                        $fail($messages[0]);
                    }
                };
            })
            ->validationMessages([
                'image' => 'File logo harus berupa gambar raster yang valid.',
                'max' => 'Ukuran logo maksimal 2 MB.',
            ])
            ->helperText('Format yang didukung: PNG, JPG, JPEG, WebP (maks. 2 MB). SVG tidak diizinkan tanpa sanitasi.');
    }
}
