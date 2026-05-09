<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class OrderPhase extends Model
{
    protected $fillable = ['name', 'sort_order'];

    /**
     * Get the statuses for the phase.
     */
    public function statuses(): HasMany
    {
        return $this->hasMany(OrderStatus::class, 'phase_id')->orderBy('sort_order');
    }

    /**
     * Scope a query to order by sort_order.
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order');
    }
}
