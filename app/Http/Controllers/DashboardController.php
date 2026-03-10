<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\CatererProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the appropriate dashboard based on user role.
     */
    public function index()
    {
        $user = Auth::user();

        // 1. Admin Dashboard Logic
        if ($user->role === 'admin') {
            return $this->adminIndex($user);
        }

        // 2. Caterer Dashboard Logic
        if ($user->role === 'caterer') {
            $catererProfile = CatererProfile::where('user_id', $user->id)
                ->withAvg('reviews', 'rating')
                ->first();
            
            $bookings = $catererProfile 
                ? Booking::where('caterer_profile_id', $catererProfile->id)
                    ->with(['user', 'review'])
                    ->latest()
                    ->get() 
                : collect();

            return view('caterer.dashboard-caterer', compact('user', 'bookings', 'catererProfile'));
        }

        // 3. Customer Dashboard Logic
        $bookings = Booking::where('user_id', $user->id)
            ->with(['catererProfile', 'review'])
            ->latest()
            ->get();

        // FIX: Fetch the single highest rated caterer for the "Spotlight" section
        $topPerformer = CatererProfile::where('status', 'verified')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_avg_rating')
            ->first(); // Get only one for the spotlight card

        // FIX: Fetch the next 3 caterers for the "Recommendations" section
        $recommendedCaterers = CatererProfile::where('status', 'verified')
            ->when($topPerformer, function($query) use ($topPerformer) {
                return $query->where('id', '!=', $topPerformer->id);
            })
            ->withAvg('reviews', 'rating')
            ->take(3)
            ->get();

        // Pass topPerformer and recommendedCaterers to match your Blade variables
        return view('dashboard', compact('user', 'bookings', 'topPerformer', 'recommendedCaterers'));
    }

    /**
     * Admin Dashboard: Analytical Overview & Moderation
     */
    private function adminIndex($user)
    {
        $users = User::with('catererProfile')->latest()->get();

        $pendingCaterers = CatererProfile::where('status', 'pending')
            ->with('user')
            ->latest()
            ->get();

        $totalRevenue = Booking::whereIn('bookings.status', ['confirmed', 'completed'])
            ->join('caterer_profiles', 'bookings.caterer_profile_id', '=', 'caterer_profiles.id')
            ->select(DB::raw('SUM(caterer_profiles.price_per_guest * bookings.pax) as total'))
            ->value('total') ?? 0;

        $customerCount = User::whereHas('bookings', function($query) {
            $query->whereMonth('created_at', Carbon::now()->month)
                  ->whereYear('created_at', Carbon::now()->year);
        })->count();

        $catererCount = User::where('role', 'caterer')->count();

        $topCaterers = CatererProfile::with('user')
            ->withCount(['bookings as confirmed_count' => function($query) {
                $query->whereIn('status', ['confirmed', 'completed']);
            }])
            ->withAvg('reviews', 'rating') 
            ->orderByDesc('confirmed_count')
            ->orderByDesc('reviews_avg_rating')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'user', 
            'pendingCaterers', 
            'users', 
            'totalRevenue',
            'customerCount',
            'catererCount',
            'topCaterers'
        ));
    }

    /**
     * Account Moderation: Suspend/Reactivate Caterer Access.
     */
    public function updateUser(Request $request, User $user)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($user->role === 'caterer' && $user->catererProfile) {
            $newStatus = $request->has('suspend') ? 'suspended' : 'verified';
            $user->catererProfile->update(['status' => $newStatus]);

            return back()->with('success', 'Caterer account status updated to ' . ucfirst($newStatus) . '.');
        }

        return back()->with('error', 'Only caterer accounts can be moderated.');
    }
}