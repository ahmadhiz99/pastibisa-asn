<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Material extends Model
{
    use HasFactory;

    protected $fillable = ['category', 'title', 'slug', 'content'];

    // Auto-generate slug unik dari title
    protected static function booted(): void
    {
        static::creating(function (Material $material) {
            if (empty($material->slug)) {
                $material->slug = self::generateUniqueSlug($material->title);
            }
        });

        static::updating(function (Material $material) {
            if ($material->isDirty('title') && !$material->isDirty('slug')) {
                $material->slug = self::generateUniqueSlug($material->title, $material->id);
            }
        });
    }

    private static function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $slug     = Str::slug($title);
        $original = $slug;
        $count    = 1;

        while (
            static::where('slug', $slug)
                  ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
                  ->exists()
        ) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    // Route model binding pakai slug bukan id
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}