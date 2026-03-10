<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CatererProfile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Updated to include profile pictures, legal permits, and pricing.
     */
    protected $fillable = [
        'user_id',
        'business_name',
        'location',
        'specialty',
        'price_per_guest',   // Added for pricing logic
        'profile_picture',   // Added for image path
        'dti_permit',        // Added for verification document
        'sanitary_permit',   // Added for verification document
        'status',            // Required for Admin Verification
    ];

    /**
     * Relationship: Get the user that owns the caterer profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: A caterer has many bookings.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Relationship: A caterer can have many reviews.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Helper: Check if the caterer is verified.
     */
    public function isVerified(): bool
    {
        return $this->status === 'verified';
    }

    /**
     * Helper: Get formatted price.
     */
    public function getFormattedPriceAttribute(): string
    {
        return '₱' . number_format($this->price_per_guest, 2);
    }
    
}