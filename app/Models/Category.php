<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'status',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Category $category) {
            if ($category->isForceDeleting()) {
                $category->subCategories()->withTrashed()->forceDelete();
            } else {
                $category->subCategories()->delete();
            }
        });

        static::restoring(function (Category $category) {
            $category->subCategories()->onlyTrashed()->restore();
        });
    }

    public function subCategories(): HasMany
    {
        return $this->hasMany(SubCategory::class)->orderBy('sort_order');
    }

    public function activeSubCategories(): HasMany
    {
        return $this->hasMany(SubCategory::class)
            ->where('status', 'active')
            ->orderBy('sort_order');
    }
}