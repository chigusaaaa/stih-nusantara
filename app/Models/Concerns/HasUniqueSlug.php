<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    protected static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model): void {
            $sourceField = method_exists($model, 'slugSourceColumn')
                ? $model->slugSourceColumn()
                : 'title';

            $sourceValue = (string) ($model->{$sourceField} ?? '');

            if ($sourceValue === '') {
                return;
            }

            if (empty($model->slug) || $model->isDirty($sourceField)) {
                $model->slug = static::generateUniqueSlug($sourceValue, $model->getKey());
            }
        });
    }

    public static function generateUniqueSlug(string $value, mixed $ignoreId = null): string
    {
        $base = Str::slug($value);
        if ($base === '') {
            $base = 'item';
        }

        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
