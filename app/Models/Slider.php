<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Slider extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'slider_title',
        'slug',
        'image',
        'link_url',
        'sort_order',
        'status',
        'description',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * Automatically generate a unique slug when creating a slider.
     */
    protected static function booted(): void
    {
        static::creating(function (Slider $slider): void {
            if (blank($slider->slug) && filled($slider->slider_title)) {
                $slider->slug = static::generateUniqueSlug($slider->slider_title);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'slider';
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

    /**
     * Get the public URL for the slider image.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: function (?string $value, array $attributes): ?string {
                $path = $attributes['image'] ?? null;

                if (blank($path)) {
                    return null;
                }

                if (preg_match('/^(https?:\/\/|\/storage\/)/i', $path)) {
                    return $path;
                }

                return Storage::disk('public')->url($path);
            }
        );
    }
}