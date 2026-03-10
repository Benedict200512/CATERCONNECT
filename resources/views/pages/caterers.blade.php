@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Playfair+Display:ital,wght@1,700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    :root {
        --primary-orange: #FF7A00;
        --deep-charcoal: #1a1a1a;
        --pure-white: #ffffff;
        --ui-accent: #f8f9fa;
        --light-gray: #f5f5f5;
        --cream: #fffbf7;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        background-color: var(--pure-white);
        font-family: 'Inter', sans-serif;
        color: var(--deep-charcoal);
        line-height: 1.6;
    }

    /* --- Page Header --- */
    .page-header {
        background: linear-gradient(135deg, var(--deep-charcoal) 0%, #2a2a2a 100%);
        color: white;
        padding: 60px 0;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: -100px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255, 122, 0, 0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .page-header-content {
        position: relative;
        z-index: 1;
    }

    .page-header h1 {
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 900;
        margin-bottom: 10px;
    }

    .page-header p {
        font-size: clamp(0.95rem, 2vw, 1.1rem);
        opacity: 0.9;
        margin: 0;
    }

    /* --- Filters Section --- */
    .filters-section {
        background: white;
        border-radius: 20px;
        padding: clamp(1.5rem, 3vw, 2rem);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 40px;
    }

    .filter-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.9rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--deep-charcoal);
        margin-bottom: 20px;
    }

    .filter-group {
        margin-bottom: 20px;
    }

    .filter-group:last-child {
        margin-bottom: 0;
    }

    .filter-label {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--deep-charcoal);
        margin-bottom: 8px;
        display: block;
    }

    .filter-input {
        background-color: var(--light-gray);
        border: 2px solid transparent;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        width: 100%;
        font-weight: 500;
    }

    .filter-input:focus {
        background-color: white;
        border-color: var(--primary-orange);
        box-shadow: 0 4px 12px rgba(255, 122, 0, 0.15);
        outline: none;
    }

    .filter-buttons {
        display: flex;
        gap: 10px;
    }

    .btn-filter {
        flex: 1;
        padding: 12px 16px;
        border: 2px solid var(--light-gray);
        border-radius: 12px;
        background: white;
        color: var(--deep-charcoal);
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-filter:hover {
        border-color: var(--primary-orange);
        color: var(--primary-orange);
    }

    .btn-filter.active {
        background: var(--primary-orange);
        border-color: var(--primary-orange);
        color: white;
    }

    .btn-search {
        background: var(--primary-orange);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-search:hover {
        background: var(--deep-charcoal);
        transform: translateY(-2px);
    }

    .btn-reset {
        background: white;
        color: var(--deep-charcoal);
        border: 2px solid var(--light-gray);
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 10px;
    }

    .btn-reset:hover {
        border-color: var(--primary-orange);
        color: var(--primary-orange);
    }

    /* --- Results Header --- */
    .results-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .results-title {
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(1.3rem, 4vw, 1.8rem);
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: -1px;
    }

    .results-count {
        background: var(--primary-orange);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .sort-select {
        padding: 10px 14px;
        border: 2px solid var(--light-gray);
        border-radius: 12px;
        background: white;
        color: var(--deep-charcoal);
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .sort-select:hover {
        border-color: var(--primary-orange);
    }

    /* --- Caterer Card --- */
    .caterer-card {
        border: 2px solid #eee;
        border-radius: 22px;
        background: white;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .caterer-card:hover {
        border-color: var(--primary-orange);
        transform: translateY(-12px);
        box-shadow: 0 16px 40px rgba(255, 122, 0, 0.12);
    }

    .card-image-wrapper {
        height: clamp(200px, 35vw, 280px);
        width: 100%;
        background: linear-gradient(135deg, #f0f0f0 0%, #e8e8e8 100%);
        position: relative;
        overflow: hidden;
    }

    .card-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .caterer-card:hover .card-image-wrapper img {
        transform: scale(1.06);
    }

    .card-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .card-verified {
        position: absolute;
        top: 15px;
        left: 15px;
        background: var(--primary-orange);
        color: white;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .card-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        padding: clamp(1rem, 3vw, 1.5rem);
    }

    .card-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        text-transform: uppercase;
        font-size: 0.95rem;
        margin-bottom: 10px;
        color: var(--deep-charcoal);
        letter-spacing: -0.5px;
    }

    .card-specialty {
        font-size: 0.8rem;
        color: var(--primary-orange);
        font-weight: 600;
        margin-bottom: 8px;
    }

    .card-location {
        font-size: 0.85rem;
        color: #666;
        margin-bottom: 12px;
    }

    .card-location i {
        color: var(--primary-orange);
        margin-right: 4px;
    }

    .card-rating {
        font-size: 0.8rem;
        margin-bottom: 15px;
    }

    .card-rating i {
        color: var(--primary-orange);
        margin-right: 4px;
    }

    .card-rating-score {
        color: var(--primary-orange);
        font-weight: 700;
    }

    .card-description {
        font-size: 0.8rem;
        color: #666;
        line-height: 1.4;
        margin-bottom: 15px;
        flex: 1;
    }

    .card-footer {
        margin-top: auto;
        padding-top: 15px;
        border-top: 2px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .price-section {
        display: flex;
        flex-direction: column;
    }

    .price-value {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        color: var(--primary-orange);
        font-size: clamp(1.1rem, 2vw, 1.3rem);
    }

    .price-label {
        font-size: 0.6rem;
        color: #999;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .btn-details {
        background: var(--deep-charcoal);
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.75rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    .btn-details:hover {
        background: var(--primary-orange);
        transform: translateY(-2px);
    }

    /* --- Empty State --- */
    .empty-state {
        text-align: center;
        padding: 80px 40px;
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-state-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--deep-charcoal);
        margin-bottom: 10px;
    }

    .empty-state-text {
        color: #999;
        font-size: 1rem;
        margin-bottom: 30px;
    }

    /* --- Pagination --- */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 50px;
        gap: 10px;
    }

    .pagination-link {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid var(--light-gray);
        border-radius: 8px;
        color: var(--deep-charcoal);
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
        text-decoration: none;
    }

    .pagination-link:hover {
        border-color: var(--primary-orange);
        color: var(--primary-orange);
    }

    .pagination-link.active {
        background: var(--primary-orange);
        border-color: var(--primary-orange);
        color: white;
    }

    /* --- Responsive --- */
    @media (max-width: 768px) {
        .filters-section {
            padding: 1rem;
        }

        .results-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .filter-buttons {
            flex-direction: column;
        }

        .btn-filter {
            padding: 10px 12px;
            font-size: 0.8rem;
        }

        .card-footer {
            flex-direction: column;
            gap: 8px;
        }

        .btn-details {
            width: 100%;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1>All Professional Caterers</h1>
            <p>Browse and discover the best catering experts across Cebu</p>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    <div class="row g-4">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <div class="filters-section">
                <h5 class="filter-title"><i class="bi bi-funnel"></i> Filter Results</h5>

                <form id="filterForm">
                    <!-- Search by Name -->
                    <div class="filter-group">
                        <label class="filter-label">Business Name</label>
                        <input type="text" name="search" class="filter-input" placeholder="Search caterer...">
                    </div>

                    <!-- Specialty Filter -->
                    <div class="filter-group">
                        <label class="filter-label">Event Type</label>
                        <div class="filter-buttons" style="flex-direction: column;">
                            <button type="button" class="btn-filter" data-filter="specialty" data-value="">All Types</button>
                            <button type="button" class="btn-filter" data-filter="specialty" data-value="Wedding">Wedding</button>
                            <button type="button" class="btn-filter" data-filter="specialty" data-value="Corporate">Corporate</button>
                            <button type="button" class="btn-filter" data-filter="specialty" data-value="Birthday">Birthday</button>
                            <button type="button" class="btn-filter" data-filter="specialty" data-value="Party">Party</button>
                        </div>
                    </div>

                    <!-- Location Filter -->
                    <div class="filter-group">
                        <label class="filter-label">Location</label>
                        <input type="text" name="location" class="filter-input" placeholder="City, area...">
                    </div>

                    <!-- Budget Range -->
                    <div class="filter-group">
                        <label class="filter-label">Max Budget (Per Guest)</label>
                        <input type="number" name="budget" class="filter-input" placeholder="₱ Amount">
                    </div>

                    <!-- Rating Filter -->
                    <div class="filter-group">
                        <label class="filter-label">Minimum Rating</label>
                        <select name="rating" class="filter-input">
                            <option value="">All Ratings</option>
                            <option value="4.5">4.5+ Stars</option>
                            <option value="4">4+ Stars</option>
                            <option value="3.5">3.5+ Stars</option>
                            <option value="3">3+ Stars</option>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <button type="submit" class="btn-search">
                        <i class="bi bi-search"></i> Search
                    </button>
                    <button type="reset" class="btn-reset">
                        <i class="bi bi-arrow-clockwise"></i> Reset Filters
                    </button>
                </form>
            </div>
        </div>

        <!-- Caterers Grid -->
        <div class="col-lg-9">
            <!-- Results Header -->
            <div class="results-header">
                <h2 class="results-title">Featured Caterers</h2>
                <span class="results-count">{{ $caterers->total() }} Caterers</span>
                <select class="sort-select">
                    <option value="latest">Latest</option>
                    <option value="rating">Highest Rated</option>
                    <option value="price-low">Price: Low to High</option>
                    <option value="price-high">Price: High to Low</option>
                </select>
            </div>

            <!-- Caterers Grid -->
            <div class="row g-4">
                @forelse($caterers as $caterer)
                    <div class="col-md-6 col-lg-6">
                        <div class="caterer-card">
                            <!-- Image -->
                            <div class="card-image-wrapper">
                                @if($caterer->profile_picture)
                                    <img src="{{ asset('storage/' . $caterer->profile_picture) }}" alt="{{ $caterer->business_name }}">
                                @else
                                    <img src="{{ asset('images/logo-placeholder.png') }}" style="object-fit: contain; opacity: 0.3;">
                                @endif

                                <!-- Verified Badge -->
                                @if($caterer->status === 'verified')
                                    <div class="card-verified">
                                        <i class="bi bi-patch-check-fill"></i>
                                    </div>
                                @endif

                                <!-- Specialty Badge -->
                                <div class="card-badge">{{ $caterer->specialty ?? 'Catering' }}</div>
                            </div>

                            <!-- Content -->
                            <div class="card-body">
                                <h3 class="card-title">{{ $caterer->business_name }}</h3>
                                <div class="card-specialty">{{ $caterer->specialty ?? 'Professional Catering' }}</div>
                                
                                <div class="card-location">
                                    <i class="bi bi-geo-alt-fill"></i>{{ $caterer->location ?? 'Cebu' }}
                                </div>

                                <!-- Rating -->
                                @if($caterer->average_rating)
                                    <div class="card-rating">
                                        <i class="bi bi-star-fill"></i>
                                        <span class="card-rating-score">{{ number_format((float)$caterer->average_rating, 1) }}</span>
                                        <span style="color: #999;">({{ $caterer->reviews_count ?? 0 }} reviews)</span>
                                    </div>
                                @else
                                    <div class="card-rating" style="color: #999;">No ratings yet</div>
                                @endif

                                <!-- Description -->
                                <div class="card-description">
                                    {{ Str::limit($caterer->description ?? 'Professional catering services', 100) }}
                                </div>

                                <!-- Footer -->
                                <div class="card-footer">
                                    <div class="price-section">
                                        <span class="price-label">Per Guest</span>
                                        <span class="price-value">₱{{ number_format($caterer->price_per_guest, 0) }}</span>
                                    </div>
                                    <a href="{{ url('/caterer/' . $caterer->id) }}" class="btn-details">
                                        <i class="bi bi-arrow-right"></i> View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="bi bi-search"></i>
                            </div>
                            <h3 class="empty-state-title">No Caterers Found</h3>
                            <p class="empty-state-text">Try adjusting your filters or search criteria to find caterers matching your needs.</p>
                            <a href="{{ url('/caterers') }}" class="btn-search" style="display: inline-block; width: auto; padding: 12px 32px;">
                                View All Caterers
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($caterers->hasPages())
                <div class="pagination-wrapper">
                    @if ($caterers->onFirstPage())
                        <span class="pagination-link" style="opacity: 0.5;">← Prev</span>
                    @else
                        <a href="{{ $caterers->previousPageUrl() }}" class="pagination-link">← Prev</a>
                    @endif

                    @foreach ($caterers->getUrlRange(1, $caterers->lastPage()) as $page => $url)
                        @if ($page == $caterers->currentPage())
                            <span class="pagination-link active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="pagination-link">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($caterers->hasMorePages())
                        <a href="{{ $caterers->nextPageUrl() }}" class="pagination-link">Next →</a>
                    @else
                        <span class="pagination-link" style="opacity: 0.5;">Next →</span>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const filterButtons = document.querySelectorAll('.btn-filter');

        // Handle filter button clicks
        filterButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from sibling buttons
                const filterType = this.dataset.filter;
                document.querySelectorAll(`[data-filter="${filterType}"]`).forEach(btn => {
                    btn.classList.remove('active');
                });

                // Add active class to clicked button
                this.classList.add('active');
            });
        });

        // Handle form submission
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Get filter values
            const search = document.querySelector('input[name="search"]').value;
            const location = document.querySelector('input[name="location"]').value;
            const budget = document.querySelector('input[name="budget"]').value;
            const rating = document.querySelector('select[name="rating"]').value;

            // Get active specialty filter
            const activeSpecialty = document.querySelector('.btn-filter.active');
            const specialty = activeSpecialty ? activeSpecialty.dataset.value : '';

            // Build query string
            const params = new URLSearchParams();
            if (search) params.append('search', search);
            if (specialty) params.append('specialty', specialty);
            if (location) params.append('location', location);
            if (budget) params.append('budget', budget);
            if (rating) params.append('rating', rating);

            // Redirect with filters
            window.location.href = '/caterers?' + params.toString();
        });

        // Handle reset button
        document.querySelector('.btn-reset').addEventListener('click', function() {
            filterForm.reset();
            filterButtons.forEach(btn => btn.classList.remove('active'));
            window.location.href = '/caterers';
        });
    });
</script>

@endsection