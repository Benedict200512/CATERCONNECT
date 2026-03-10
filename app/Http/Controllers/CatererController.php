<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CatererProfile;
use App\Models\User;
use App\Notifications\AppNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CatererController extends Controller
{
    /**
     * Display a listing of pending caterer applications for Admin.
     */
    public function pendingList(): View
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $pendingCaterers = CatererProfile::where('status', 'pending')
            ->with('user')
            ->latest()
            ->get();

        return view('admin.verifications', compact('pendingCaterers'));
    }

    /**
     * Store a newly created caterer profile and notify Admins.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'business_name'   => 'required|string|max:255',
            'location'        => 'required|string',
            'specialty'       => 'required|string|max:255',
            'price_per_guest' => 'required|numeric|min:0',
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'dti_permit'      => 'required|mimes:pdf,jpg,jpeg,png|max:5120', 
            'sanitary_permit' => 'required|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $profilePath  = $request->file('profile_picture')->store('profiles', 'public');
        $dtiPath      = $request->file('dti_permit')->store('permits', 'public');
        $sanitaryPath = $request->file('sanitary_permit')->store('permits', 'public');

        $caterer = CatererProfile::create([
            'user_id'         => Auth::id(),
            'business_name'   => $request->business_name,
            'location'        => $request->location,
            'specialty'       => $request->specialty,
            'price_per_guest' => $request->price_per_guest,
            'profile_picture' => $profilePath,
            'dti_permit'      => $dtiPath,
            'sanitary_permit' => $sanitaryPath,
            'status'          => 'pending', 
        ]);

        // Update role to caterer immediately
        Auth::user()->update(['role' => 'caterer']);

        // --- NOTIFY ADMINS ---
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new AppNotification([
                'title'   => 'New Caterer Application',
                'message' => $request->business_name . ' has submitted documents for verification.',
                'url'     => url('/admin/verifications'),
                'type'    => 'warning'
            ]));
        }

        return redirect('/dashboard')->with('success', 'Application submitted! We will review your permits shortly.');
    }

    /**
     * Show the edit form for the Caterer.
     */
    public function edit(): View
    {
        $user = Auth::user();
        $caterer = $user->catererProfile;

        if (!$caterer) {
            abort(404, 'Caterer profile not found.');
        }

        return view('caterer.edit-profile', compact('caterer', 'user'));
    }

    /**
     * Update the business profile.
     */
    public function update(Request $request): RedirectResponse
    {
        $caterer = Auth::user()->catererProfile;

        if (!$caterer) {
            abort(403, 'Unauthorized profile access.');
        }

        $request->validate([
            'business_name'   => 'required|string|max:255',
            'location'        => 'required|string',
            'specialty'       => 'required|string|max:255',
            'price_per_guest' => 'required|numeric|min:0',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['business_name', 'location', 'specialty', 'price_per_guest']);

        if ($request->hasFile('profile_picture')) {
            if ($caterer->profile_picture) {
                Storage::disk('public')->delete($caterer->profile_picture);
            }
            $data['profile_picture'] = $request->file('profile_picture')->store('profiles', 'public');
        }

        $caterer->update($data);

        return redirect('/dashboard')->with('success', 'Business information updated successfully.');
    }

    /**
     * Approve caterer and notify them.
     */
    public function approve($id): RedirectResponse
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Only administrators can approve caterers.');
        }

        $caterer = CatererProfile::findOrFail($id);
        $caterer->update(['status' => 'verified']);

        // --- NOTIFY THE CATERER ---
        $caterer->user->notify(new AppNotification([
            'title'   => 'Account Verified',
            'message' => 'Congratulations! Your caterer profile has been approved and is now live.',
            'url'     => url('/dashboard'),
            'type'    => 'success'
        ]));

        return back()->with('success', 'Caterer has been verified and is now live.');
    }
}