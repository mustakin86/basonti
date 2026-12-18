<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'vendor_id',
        'category_id',
        'product_name',
        'slug',
        'sku',
        'brand',
        'thumbnail',
        'gallery',
        'price',
        'discount_price',
        'quantity',
        'unit',
        'color',
        'size',
        'weight',
        'short_description',
        'description',
        'status',
        'is_featured',
    ];

    /**
     * The attributes that should be appended to JSON responses.
     *
     * @var list<string>
     */
    protected $appends = [
        'thumbnail_url',
        'gallery_urls',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'price' => 'decimal:2',
            'discount_price' => 'decimal:2',
            'quantity' => 'integer',
            'weight' => 'decimal:2',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product): void {
            if (blank($product->slug) && filled($product->product_name)) {
                $product->slug = static::generateUniqueSlug($product->product_name);
            }
        });
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'product';
        $slug = $baseSlug;
        $counter = 1;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    protected static function resolveMediaUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (preg_match('/^(https?:\/\/|\/storage\/)/i', $path)) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value, array $attributes): ?string => static::resolveMediaUrl(
                $attributes['thumbnail'] ?? null
            )
        );
    }

    protected function galleryUrls(): Attribute
    {
        return Attribute::make(
            get: function (): array {
                $items = is_array($this->gallery) ? $this->gallery : [];

                return array_values(
                    array_filter(
                        array_map(fn ($path) => static::resolveMediaUrl(is_string($path) ? $path : null), $items)
                    )
                );
            }
        );
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}