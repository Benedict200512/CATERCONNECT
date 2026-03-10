<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'caterer_profile_id' => 'required|exists:caterer_profiles,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        // WBS 6.2: Logic to ensure only the customer of a COMPLETED booking can rate
        $booking = Booking::where('id', $request->booking_id)
            ->where('user_id', Auth::id())
            ->where('status', 'completed')
            ->firstOrFail();

        // Prevent double reviews for the same booking
        $exists = Review::where('booking_id', $request->booking_id)->exists();
        if ($exists) {
            return back()->with('error', 'You have already reviewed this booking.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'booking_id' => $request->booking_id,
            'caterer_profile_id' => $request->caterer_profile_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Thank you for your feedback! Your review helps maintain our quality standards.');
    }
}