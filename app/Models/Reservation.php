<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use \App\Models\Concerns\HasAppModeScope;

    protected $fillable = [
        'booking_code', 'guest_id', 'room_id', 'booking_source', 'rate_plan',
        'ota_or_group_name', 'check_in_date', 'check_out_date',
        'room_rate', 'meal_supplement', 'status', 'checked_in_at', 'checked_out_at'
    ];

    public const RATE_PLANS = [
        'RO' => ['name' => 'Room Only', 'supplement' => 0],
        'RB' => ['name' => 'Room & Breakfast', 'supplement' => 75000],
    ];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function folioItems()
    {
        return $this->hasMany(FolioItem::class);
    }

    public function getRatePlanLabelAttribute(): string
    {
        return self::RATE_PLANS[$this->rate_plan]['badge'] ?? ($this->rate_plan . ' • Standard');
    }

    public function getNightsAttribute(): int
    {
        $nights = Carbon::parse($this->check_in_date)->diffInDays(Carbon::parse($this->check_out_date));
        return max(1, $nights);
    }

    public function getTotalChargesAttribute(): float
    {
        return (float) $this->folioItems()->where('type', 'charge')->sum('amount');
    }

    public function getTotalPaymentsAttribute(): float
    {
        return (float) $this->folioItems()->where('type', 'payment')->sum('amount');
    }

    public function getBalanceAttribute(): float
    {
        return $this->total_charges - $this->total_payments;
    }
}