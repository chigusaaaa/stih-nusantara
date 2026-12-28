<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegalArticle extends Model
{
    use HasFactory, HasUniqueSlug;

    public const LEGAL_FIELDS = [
        'Hukum Pidana',
        'Hukum Perdata',
        'Hukum Tata Negara',
        'Hukum Bisnis',
        'Hukum Siber & Data',
        'Hukum Administrasi Negara',
    ];

    protected $fillable = [
        'title',
        'slug',
        'author_name',
        'legal_field',
        'summary',
        'content',
        'reference_law',
        'thumbnail',
        'is_published',
        'published_at',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return MediaStorage::url($this->thumbnail);
    }
}
