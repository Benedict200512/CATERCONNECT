<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Requirement: Online Booking & Inquiry Tracking.
     */
    protected $fillable = [
        'user_id',
        'caterer_profile_id',
        'event_date',
        'pax',
        'status', // pending, confirmed, rejected, completed
        'rejection_reason',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'event_date' => 'date',
        'pax' => 'integer',
    ];

    /**
     * Relationship: The customer who made the booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: The caterer profile assigned to this booking.
     */
    public function catererProfile(): BelongsTo
    {
        return $this->belongsTo(CatererProfile::class);
    }

    /**
     * Relationship: The chat messages associated with this booking inquiry.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at', 'asc');
    }

    /**
     * Relationship: The review associated with this completed event.
     * Task 6.1: Verification check for feedback.
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Helper: Calculate the total estimated price.
     * Usage: $booking->total_price
     */
    public function getTotalPriceAttribute(): float
    {
        if (!$this->catererProfile) return 0.00;
        return (float) ($this->pax * $this->catererProfile->price_per_guest);
    }

    /**
     * Helper: Check if the booking can still be modified (pending state).
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}