<?php

namespace App\Models\Concerns;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait CleansUpMediaFiles
{
    /**
     * Boot the media cleanup model event listeners.
     */
    protected static function bootCleansUpMediaFiles(): void
    {
        static::updated(function (Model $model): void {
            $pendingDeletions = [];

            foreach ($model->mediaAttributes() as $attribute => $disk) {
                if (! $model->wasChanged($attribute)) {
                    continue;
                }

                $original = $model->getOriginal($attribute);
                $current = $model->getAttribute($attribute);

                if (is_string($original) && $original !== '' && $original !== $current) {
                    $pendingDeletions[] = [
                        'path' => $original,
                        'disk' => $disk,
                    ];
                }
            }

            if ($pendingDeletions === []) {
                return;
            }

            DB::connection($model->getConnectionName())->afterCommit(
                static function () use ($pendingDeletions): void {
                    foreach ($pendingDeletions as $item) {
                        MediaUrl::deleteIfLocal($item['path'], $item['disk']);
                    }
                }
            );
        });

        static::deleted(function (Model $model): void {
            if (method_exists($model, 'isForceDeleting') && ! $model->isForceDeleting()) {
                return;
            }

            $pendingDeletions = [];

            foreach ($model->mediaAttributes() as $attribute => $disk) {
                $path = $model->getAttribute($attribute);

                if (is_string($path) && $path !== '') {
                    $pendingDeletions[] = [
                        'path' => $path,
                        'disk' => $disk,
                    ];
                }
            }

            if ($pendingDeletions === []) {
                return;
            }

            DB::connection($model->getConnectionName())->afterCommit(
                static function () use ($pendingDeletions): void {
                    foreach ($pendingDeletions as $item) {
                        MediaUrl::deleteIfLocal($item['path'], $item['disk']);
                    }
                }
            );
        });
    }

    /**
     * Map of media attribute names to their storage disk names.
     *
     * @return array<string, string>
     */
    abstract protected function mediaAttributes(): array;
}
