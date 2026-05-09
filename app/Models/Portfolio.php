<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        'title',
        'category',
        'youtube_url',
        'thumbnail_url',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    /**
     * Get featured portfolios ordered by sort_order.
     */
    public static function featured()
    {
        return self::where('is_featured', true)
            ->orderBy('sort_order')
            ->get();
    }
}
