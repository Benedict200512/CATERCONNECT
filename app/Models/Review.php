<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Requirement: Only verified customers can leave ratings.
     */
    protected $fillable = [
        'user_id',
        'caterer_profile_id',
        'booking_id',
        'rating',
        'comment',
    ];

    /**
     * Relationship: The user (customer) who wrote the review.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: The caterer being reviewed.
     */
    public function catererProfile(): BelongsTo
    {
        return $this->belongsTo(CatererProfile::class);
    }

    /**
     * Relationship: The specific booking this review is for.
     * Prevents duplicate reviews for the same event.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}