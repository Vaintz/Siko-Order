<?php

namespace App\Models;

use Database\Factories\VariantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Variant extends Model
{
    /** @use HasFactory<VariantFactory> */
    use HasFactory;

    protected $fillable = ['name', 'description', 'image_path', 'base_price', 'is_available'];

    protected function casts(): array
    {
        return ['base_price' => 'integer', 'is_available' => 'boolean'];
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'cloudinary:')) {
            $cloudName = config('services.cloudinary.cloud_name');

            if (! $cloudName && config('services.cloudinary.url')) {
                $cloudName = parse_url(config('services.cloudinary.url'), PHP_URL_HOST);
            }

            if ($cloudName) {
                $publicId = substr($this->image_path, strlen('cloudinary:'));

                return "https://res.cloudinary.com/{$cloudName}/image/upload/{$publicId}";
            }

            return null;
        }

        // Keep compatibility with images uploaded before Cloudinary was enabled.
        return asset('storage/'.$this->image_path);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
