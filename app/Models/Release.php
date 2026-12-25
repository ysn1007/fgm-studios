<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Release extends Model
{
    use HasFactory;

    protected $fillable = [
        'genre_id',
        'artist',
        'title',
        'slug',
        'type',
        'cover_path',
        'release_date',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class, 'genre_id');
    }

    public function tracks(): HasMany
    {
        return $this->hasMany(Track::class);
    }

    protected function year(): Attribute
    {
        return Attribute::make(
            get: fn (): ?int => $this->release_date?->year,
        );
    }

    protected function genreName(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->genre?->name,
        );
    }
}