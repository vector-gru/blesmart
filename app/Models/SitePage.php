<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitePage extends Model
{
    protected $table    = 'site_pages';
    protected $fillable = ['slug', 'title', 'content'];

    /** Quick content lookup by slug. Returns null when slug doesn't exist. */
    public static function getContent(string $slug): ?string
    {
        return static::where('slug', $slug)->value('content');
    }

    /** Find by slug or return a new unsaved instance with that slug. */
    public static function findBySlug(string $slug): static
    {
        return static::firstOrNew(['slug' => $slug]);
    }
}
