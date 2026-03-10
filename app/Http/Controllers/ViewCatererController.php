<?php

namespace App\Http\Controllers;

use App\Models\CatererProfile;
use Illuminate\Http\Request;

class ViewCatererController extends Controller
{
    /**
     * Display a listing of all caterers with filtering options
     */
    public function index(Request $request)
    {
        $query = CatererProfile::where('status', 'verified')
            ->with(['user', 'reviews'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        // Search by business name
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('business_name', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%");
        }

        // Filter by specialty (event type)
        if ($request->filled('specialty')) {
            $specialty = $request->input('specialty');
            $query->where('specialty', 'LIKE', "%{$specialty}%");
        }

        // Filter by location
        if ($request->filled('location')) {
            $location = $request->input('location');
            $query->where('location', 'LIKE', "%{$location}%");
        }

        // Filter by budget (price per guest)
        if ($request->filled('budget')) {
            $budget = (int)$request->input('budget');
            $query->where('price_per_guest', '<=', $budget);
        }

        // Filter by minimum rating
        if ($request->filled('rating')) {
            $rating = (float)$request->input('rating');
            $query->havingAvg('reviews.rating', '>=', $rating);
        }

        // Sort by selection
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'rating':
                $query->orderByDesc('reviews_avg_rating');
                break;
            case 'price-low':
                $query->orderBy('price_per_guest', 'asc');
                break;
            case 'price-high':
                $query->orderBy('price_per_guest', 'desc');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        // Paginate results (12 per page)
        $caterers = $query->paginate(12)->appends($request->query());

        return view('pages.caterers', compact('caterers'));
    }

    /**
     * Display a specific caterer's details
     */
    public function show($id)
    {
        $caterer = CatererProfile::where('id', $id)
            ->with(['user', 'reviews.user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->firstOrFail();

        return view('caterer-details', compact('caterer'));
    }
};