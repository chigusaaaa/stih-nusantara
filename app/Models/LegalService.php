<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegalService extends Model
{
    use HasFactory, HasUniqueSlug;

    public const CATEGORIES = [
        'konsultasi' => 'Konsultasi Hukum',
        'litigasi' => 'Pendampingan Litigasi',
        'non-litigasi' => 'Mediasi & Non-Litigasi',
        'penyuluhan' => 'Penyuluhan Hukum',
    ];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'summary',
        'description',
        'requirements',
        'schedule',
        'contact_info',
        'image',
        'is_active',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaStorage::url($this->image);
    }
}
