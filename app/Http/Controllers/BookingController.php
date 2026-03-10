<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use App\Notifications\AppNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Check if a date is already taken by a confirmed booking.
     */
    public function apiCheckAvailability(Request $request): JsonResponse
    {
        if (!$request->has(['caterer_id', 'date'])) {
            return response()->json(['error' => 'Missing parameters'], 400);
        }

        $isFullyBooked = Booking::where('caterer_profile_id', (int)$request->caterer_id)
            ->where('event_date', $request->date)
            ->where('status', 'confirmed')
            ->exists();

        return response()->json(['available' => !$isFullyBooked]);
    }

    /**
     * Display the specific booking (Chat & Event Brief).
     */
    public function show($id): View
    {
        $booking = Booking::with(['user', 'catererProfile.user', 'messages'])->findOrFail((int)$id);
        $user = Auth::user();

        // AUTHORIZATION: Ensure only the customer or the caterer can access
        $isCustomer = (int)$booking->user_id === (int)$user->id;
        $isCaterer = $user->catererProfile && (int)$booking->caterer_profile_id === (int)$user->catererProfile->id;

        if (!$isCustomer && !$isCaterer) {
            abort(403, 'Unauthorized access.');
        }

        // Mark incoming messages as read
        $booking->messages()
            ->where('sender_id', '!=', (int)$user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('caterer.bookings.show', compact('booking'));
    }

    /**
     * Create a new booking request (Customer side).
     */
    public function store(Request $request): RedirectResponse
    {
        if (Auth::user()->role === 'admin') {
            return back()->with('error', 'Admins cannot place orders.');
        }

        $request->validate([
            'caterer_profile_id' => 'required|exists:caterer_profiles,id',
            'event_date' => 'required|date|after:today',
            'pax' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request) {
            $booking = Booking::create([
                'user_id' => (int)Auth::id(),
                'caterer_profile_id' => (int)$request->caterer_profile_id,
                'event_date' => $request->event_date,
                'pax' => (int)$request->pax,
                'status' => 'pending',
            ]);

            // Notify Caterer
            $booking->catererProfile->user->notify(new AppNotification([
                'title' => 'New Inquiry',
                'message' => 'New booking request for ' . Carbon::parse($booking->event_date)->format('M d, Y'),
                'url' => route('bookings.show', $booking->id),
                'type' => 'info'
            ]));

            return redirect('/dashboard')->with('success', 'Inquiry sent successfully!');
        });
    }

    /**
     * Update booking status (Caterer side: Confirm/Reject/Complete).
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $booking = Booking::findOrFail((int)$id);
        $user = Auth::user();
        $catererProfile = $user->catererProfile;

        if (!$catererProfile || (int)$catererProfile->id !== (int)$booking->caterer_profile_id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'status' => 'required|in:confirmed,rejected,completed',
            'rejection_reason' => 'required_if:status,rejected|string|max:255|nullable',
            'custom_reason' => 'nullable|string|max:500',
        ]);

        try {
            return DB::transaction(function () use ($request, $booking) {
                $status = $request->status;
                $message = 'Booking status updated successfully.';
                $notifyTitle = 'Update';
                $notifyType = 'info';

                if ($status === 'confirmed') {
                    // Conflict Check
                    $conflictExists = Booking::where('caterer_profile_id', $booking->caterer_profile_id)
                        ->where('event_date', $booking->event_date)
                        ->where('status', 'confirmed')
                        ->where('id', '!=', $booking->id)
                        ->exists();

                    if ($conflictExists) {
                        return redirect()->back()->with('error', 'A confirmed event already exists for this date.');
                    }

                    // Auto-reject other pending inquiries for the same date
                    Booking::where('caterer_profile_id', (int)$booking->caterer_profile_id)
                        ->where('event_date', $booking->event_date)
                        ->where('status', 'pending')
                        ->where('id', '!=', (int)$booking->id)
                        ->update([
                            'status' => 'rejected',
                            'rejection_reason' => 'The caterer accepted another booking for this date.'
                        ]);

                    $booking->update(['status' => 'confirmed', 'rejection_reason' => null]);
                    $notifyTitle = 'Booking Confirmed';
                    $notifyType = 'success';
                    $message = 'The date is now officially reserved.';

                } elseif ($status === 'rejected') {
                    $finalReason = $request->rejection_reason . ($request->custom_reason ? ': ' . $request->custom_reason : '');
                    $booking->update(['status' => 'rejected', 'rejection_reason' => $finalReason]);
                    $notifyTitle = 'Booking Rejected';
                    $notifyType = 'danger';
                    $message = 'The inquiry has been rejected.';

                } elseif ($status === 'completed') {
                    $booking->update(['status' => 'completed']);
                    $notifyTitle = 'Event Completed';
                    $notifyType = 'success';
                    $message = 'Event marked as completed.';
                }

                // Notify Customer
                $booking->user->notify(new AppNotification([
                    'title' => $notifyTitle,
                    'message' => "Your booking for " . Carbon::parse($booking->event_date)->format('M d, Y') . " is now " . ucfirst($status),
                    'url' => route('bookings.show', $booking->id),
                    'type' => $notifyType
                ]));

                return redirect()->route('dashboard')->with('success', $message);
            });
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }

    /**
     * Get JSON events for FullCalendar.
     */
    public function getCalendarEvents(): JsonResponse
    {
        $user = Auth::user();
        if (!$user->catererProfile) {
            return response()->json([]);
        }

        $bookings = Booking::where('caterer_profile_id', (int)$user->catererProfile->id)
            ->whereIn('status', ['confirmed', 'completed'])
            ->get()
            ->map(fn($b) => [
                'id' => (int)$b->id,
                'title' => ($b->status === 'completed' ? '✔ ' : '') . 'PAX: ' . (int)$b->pax,
                'start' => $b->event_date->toDateString(),
                'backgroundColor' => $b->status === 'completed' ? '#6c757d' : '#FF7A00',
                'borderColor' => $b->status === 'completed' ? '#6c757d' : '#FF7A00',
                'url' => route('bookings.show', $b->id)
            ]);

        return response()->json($bookings);
    }
}