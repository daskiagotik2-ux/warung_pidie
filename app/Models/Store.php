<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'owner_name',
        'description',
        'district',
        'logo',
        'banner',
        'whatsapp',
        'contact_email',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function featuredProduct(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Product::class)->whereNotNull('image')->latestOfMany();
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->uploadedImageUrl($this->attributes['logo'] ?? null);
    }

    public function getBannerUrlAttribute(): ?string
    {
        return $this->uploadedImageUrl($this->attributes['banner'] ?? null);
    }

    private function uploadedImageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }

        return Storage::disk(config('filesystems.upload_disk', 'public'))->url($path);
    }
}
