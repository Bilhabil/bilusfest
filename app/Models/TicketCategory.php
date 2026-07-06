<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TicketCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'price',
        'quota',
        'sold',
        'status',
    ];

    protected $appends = [
        'remaining_quota',
        'availability_status',
        'is_sold_out',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function getRemainingQuotaAttribute(): int
    {
        return max($this->quota - $this->sold, 0);
    }

    public function getIsSoldOutAttribute(): bool
    {
        return $this->remaining_quota <= 0;
    }

    public function getAvailabilityStatusAttribute(): string
    {
        return $this->is_sold_out ? 'Sold Out' : Str::headline($this->status);
    }

    public function syncAvailabilityStatus(?string $baseStatus = null): bool
    {
        if ($this->is_sold_out) {
            $nextStatus = 'sold_out';
        } elseif ($baseStatus === 'inactive') {
            $nextStatus = 'inactive';
        } else {
            $nextStatus = 'active';
        }

        return $this->updateQuietly([
            'status' => $nextStatus,
        ]);
    }
}
