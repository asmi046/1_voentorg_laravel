<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class SitePage extends Model
{
    use AsSource;
    use Filterable;
    use HasFactory;

    protected $fillable = [
        'title',
        'anchor',
        'slug',
        'content',
        'published',
        'sort',
        'seo_title',
        'seo_description',
    ];

    protected $casts = [
        'published' => 'boolean',
    ];

    protected $allowedSorts = [
        'title',
        'sort',
    ];

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function getAnchorTextAttribute(): string
    {
        return $this->anchor ?: $this->title;
    }

    public function setSlugAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['slug'] = Str::slug($this->title) ?: Str::random(8);
        } else {
            $this->attributes['slug'] = $value;
        }
    }
}
