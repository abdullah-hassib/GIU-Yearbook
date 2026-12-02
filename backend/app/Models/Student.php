<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    public const FACULTIES = ['Engineering', 'Informatics', 'Design', 'Business'];

    protected $fillable = [
        'name', 'faculty', 'class_year', 'quote', 'photo', 'photo_public_id', 'featured',
    ];

    protected function casts(): array
    {
        return ['featured' => 'boolean', 'class_year' => 'integer'];
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, fn (Builder $q, string $search) => $q->where('name', 'like', "%{$search}%"))
            ->when($filters['faculty'] ?? null, fn (Builder $q, string $faculty) => $q->where('faculty', $faculty));
    }
}
