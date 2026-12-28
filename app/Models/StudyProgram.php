<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'degree',
        'accreditation',
        'description',
        'career_prospects',
        'image',
    ];

    public function slugSourceColumn(): string
    {
        return 'name';
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaStorage::url($this->image);
    }
}
