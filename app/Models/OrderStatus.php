<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class OrderStatus extends Model
{
    protected $fillable = ['phase_id', 'name', 'sort_order'];

    /**
     * Get the phase that owns the status.
     */
    public function phase(): BelongsTo
    {
        return $this->belongsTo(OrderPhase::class, 'phase_id');
    }

    /**
     * Scope a query to order by sort_order.
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order');
    }
}
