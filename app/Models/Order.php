<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'order_id',
        'package_id',
        'client_name',
        'project_title',
        'current_status_id',
        'duration_days',
        'accommodation_cost',
        'accommodation_days',
        'total_price',
        'dp_amount',
        'payment_status',
        'estimated_completion_date',
        'notes',
    ];

    protected $casts = [
        'estimated_completion_date' => 'date',
        'duration_days' => 'integer',
        'accommodation_cost' => 'integer',
        'accommodation_days' => 'integer',
        'total_price' => 'integer',
        'dp_amount' => 'integer',
    ];

    /**
     * Get the package associated with this order.
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Get the current status associated with this order.
     */
    public function currentStatus(): BelongsTo
    {
        return $this->belongsTo(OrderStatus::class, 'current_status_id');
    }

    /**
     * Get all possible payment statuses.
     */
    public static function paymentStatuses(): array
    {
        return [
            'unpaid' => 'Belum Bayar',
            'dp_paid' => 'DP Dibayar',
            'paid' => 'Lunas',
        ];
    }

    /**
     * Get progress percentage based on all statuses globally.
     */
    public function progressPercent(): int
    {
        if (!$this->current_status_id) {
            return 0;
        }

        // Get all statuses ordered by their phase, then by their own sort order
        $allStatuses = OrderStatus::join('order_phases', 'order_statuses.phase_id', '=', 'order_phases.id')
            ->orderBy('order_phases.sort_order')
            ->orderBy('order_statuses.sort_order')
            ->select('order_statuses.id')
            ->pluck('id')
            ->toArray();

        if (empty($allStatuses)) {
            return 0;
        }

        $totalSteps = count($allStatuses);
        // Position is 0-indexed, so we add 1 for calculation unless it's the very first step
        $currentIndex = array_search($this->current_status_id, $allStatuses);
        
        if ($currentIndex === false) {
            return 0;
        }

        // if there's only 1 step, it's 100%
        if ($totalSteps <= 1) {
            return 100;
        }

        return intval(($currentIndex / ($totalSteps - 1)) * 100);
    }

    /**
     * Calculate accommodation total.
     */
    public function accommodationTotal(): int
    {
        return $this->accommodation_cost * $this->accommodation_days;
    }

    /**
     * Get remaining payment amount.
     */
    public function remainingPayment(): int
    {
        return max(0, $this->total_price - $this->dp_amount);
    }

    /**
     * Format price as Indonesian Rupiah.
     */
    public function formattedTotalPrice(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    /**
     * Format DP as Indonesian Rupiah.
     */
    public function formattedDpAmount(): string
    {
        return 'Rp ' . number_format($this->dp_amount, 0, ',', '.');
    }

    /**
     * Generate next order ID.
     */
    public static function generateOrderId(): string
    {
        $date = now()->format('Ymd');
        $last = self::where('order_id', 'like', "ORD-{$date}-%")
            ->orderBy('order_id', 'desc')
            ->first();

        if ($last) {
            $lastNum = intval(substr($last->order_id, -3));
            $nextNum = str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextNum = '001';
        }

        return "ORD-{$date}-{$nextNum}";
    }
}
