@extends('layouts.app')

@section('content')
<div class="caterer-dashboard-wrapper" style="background-color: #f8f9fa; min-height: 100vh; padding-bottom: 3rem;">
    <div class="container-fluid py-4 px-3 px-lg-5">
        
        {{-- Breadcrumb --}}
        <div class="mb-4" style="font-size: 0.9rem;">
            <a href="{{ url('/') }}" class="text-decoration-none" style="color: #6b7280;">
                <i class="bi bi-house-door"></i> Home
            </a>
            <span style="color: #d1d5db; margin: 0 0.5rem;">/</span>
            <span style="color: #FF7A00; font-weight: 600;">Dashboard</span>
        </div>

        <div class="row g-4">
            {{-- LEFT SIDEBAR --}}
            <div class="col-lg-3 col-xl-3 d-none d-lg-block">
                {{-- Profile Card --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);">
                    <div class="card-body p-4 text-center">
                        <div class="d-inline-block rounded-circle mb-3 d-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px; background: linear-gradient(135deg, #FF7A00, #ff9d42); color: white; font-size: 32px; font-weight: bold;">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <h6 class="fw-bold text-white mb-1" style="font-size: 1rem;">{{ Auth::user()->name }}</h6>
                        <small class="text-white-50" style="font-size: 0.8rem;">{{ Auth::user()->email }}</small>
                    </div>
                </div>

                {{-- Navigation --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-0">
                        <ul class="list-unstyled mb-0">
                            <li>
                                <a href="{{ url('/dashboard') }}" 
                                   class="d-block px-4 py-3 text-decoration-none {{ Request::is('dashboard') ? 'bg-light text-dark' : 'text-muted' }} fw-bold transition-all"
                                   style="border-left: 4px solid {{ Request::is('dashboard') ? '#FF7A00' : 'transparent' }}; font-size: 0.95rem;">
                                    <i class="bi bi-grid-fill me-2"></i> Dashboard
                                </a>
                            </li>
                            <li style="border-top: 1px solid #e5e7eb;">
                                <a href="#reviews" 
                                   class="d-block px-4 py-3 text-decoration-none text-muted fw-bold transition-all"
                                   style="font-size: 0.95rem;">
                                    <i class="bi bi-star-fill me-2"></i> Reviews
                                </a>
                            </li>
                            <li style="border-top: 1px solid #e5e7eb;">
                                <a href="{{ route('caterer.edit') }}" 
                                   class="d-block px-4 py-3 text-decoration-none text-muted fw-bold transition-all"
                                   style="font-size: 0.95rem;">
                                    <i class="bi bi-shop me-2"></i> Business Profile
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Business Account Card --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mt-4">
                    <div class="card-body p-4" style="background: linear-gradient(135deg, #FFF5E6 0%, #FFEBCC 100%);">
                        <p class="text-muted small fw-bold text-uppercase mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">Business Account</p>
                        <h6 class="fw-bold text-dark mb-2" style="font-size: 0.95rem;">{{ $catererProfile->business_name ?? 'Caterer Profile' }}</h6>
                        <div class="d-flex gap-2 mb-3">
                            <span class="badge rounded-pill px-2 py-1 fw-bold" 
                                  style="background: {{ ($catererProfile->status ?? 'pending') === 'verified' ? '#10b981' : '#f59e0b' }}; 
                                         color: white; font-size: 0.7rem;">
                                <i class="bi {{ ($catererProfile->status ?? 'pending') === 'verified' ? 'bi-patch-check-fill' : 'bi-hourglass-split' }}"></i>
                                {{ ucfirst($catererProfile->status ?? 'Pending') }}
                            </span>
                            @if($catererProfile->average_rating)
                                <span class="badge rounded-pill px-2 py-1 fw-bold" style="background: #FF7A00; color: white; font-size: 0.7rem;">
                                    <i class="bi bi-star-fill"></i> {{ number_format((float)$catererProfile->average_rating, 1) }}
                                </span>
                            @endif
                        </div>
                        <a href="{{ route('caterer.edit') }}" class="btn btn-sm btn-dark rounded-pill w-100 fw-bold mb-2" style="font-size: 0.8rem;">
                            <i class="bi bi-pencil me-1"></i> Edit Profile
                        </a>
                        <a href="{{ url('/caterer/menu') }}" class="btn btn-sm btn-outline-dark rounded-pill w-100 fw-bold mb-2" style="font-size: 0.8rem; color: #FF7A00; border-color: #FF7A00;">
                            <i class="bi bi-card-list me-1"></i> Add/Edit Menus
                        </a>
                        <a href="{{ url('/caterer/packages') }}" class="btn btn-sm btn-outline-dark rounded-pill w-100 fw-bold" style="font-size: 0.8rem; color: #FF7A00; border-color: #FF7A00;">
                            <i class="bi bi-box-seam me-1"></i> Add/Edit Packages
                        </a>
                    </div>
                </div>

                {{-- Help & Support --}}
                <div class="mt-4 px-2">
                    <a href="#" class="d-block text-decoration-none text-muted fw-500 mb-3 small">
                        <i class="bi bi-question-circle me-2"></i> Help & Support
                    </a>
                    <a href="#" class="d-block text-decoration-none text-muted fw-500 small">
                        <i class="bi bi-file-text me-2"></i> Terms & Privacy
                    </a>
                </div>
            </div>

            {{-- MAIN CONTENT --}}
            <div class="col-lg-9 col-xl-9">
                {{-- Verification Alert (Outside Blur) --}}
                @if(($catererProfile->status ?? 'pending') !== 'verified')
                    <div class="alert alert-warning alert-dismissible fade show rounded-4 border-0 mb-4 p-4" 
                         role="alert" style="background: #fffbeb; border-left: 4px solid #f59e0b; position: relative; z-index: 10;">
                        <div class="d-flex gap-3">
                            <div style="font-size: 2rem;">⏳</div>
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Verification Pending</h5>
                                <p class="text-muted mb-0">Your business permits are under review. Most features will be available once verified. This typically takes 1-2 business days.</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Blurred Content Container --}}
                <div style="{{ (($catererProfile->status ?? 'pending') !== 'verified') ? 'filter: blur(4px); pointer-events: none; opacity: 0.6;' : '' }}">
                    {{-- Flash Messages --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert" style="background: #d1fae5; border-left: 4px solid #10b981; color: #065f46;">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <strong>Success!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Header Section --}}
                    <div class="d-flex justify-content-between align-items-start mb-4 gap-3 flex-wrap">
                        <div>
                            <h1 class="fw-bold mb-2" style="font-size: 2rem; color: #1a1a1a;">
                                Caterer <span style="color: #FF7A00;">Dashboard</span>
                            </h1>
                            <p class="text-muted mb-0">Welcome back, <strong>{{ explode(' ', Auth::user()->name)[0] }}</strong>! Here's your catering business overview.</p>
                        </div>
                        <div>
                            <span class="badge rounded-pill px-3 py-2 fw-bold" 
                                  style="background: {{ ($catererProfile->status ?? 'pending') === 'verified' ? '#d1fae5' : '#fef3c7' }}; 
                                         color: {{ ($catererProfile->status ?? 'pending') === 'verified' ? '#065f46' : '#92400e' }}; 
                                         font-size: 0.9rem;">
                                <i class="bi {{ ($catererProfile->status ?? 'pending') === 'verified' ? 'bi-patch-check-fill' : 'bi-hourglass-split' }}"></i>
                                {{ ucfirst($catererProfile->status ?? 'Pending') }}
                            </span>
                        </div>
                    </div>

                    {{-- Stats Cards Row --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 rounded-3 overflow-hidden h-100 transition-transform" style="background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-flex-start">
                                        <div>
                                            <p class="text-muted small fw-bold text-uppercase mb-2" style="font-size: 0.75rem; letter-spacing: 1px; color: #6b7280;">Total Bookings</p>
                                            <h3 class="fw-bold mb-0" style="color: #1a1a1a; font-size: 3rem; line-height: 1;">{{ (int) $bookings->count() }}</h3>
                                        </div>
                                        <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 60px; background: #dbeafe; flex-shrink: 0;">
                                            <i class="bi bi-check2" style="color: #3b82f6; font-size: 1.8rem;"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 rounded-3 overflow-hidden h-100 transition-transform" style="background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-flex-start">
                                        <div>
                                            <p class="text-muted small fw-bold text-uppercase mb-2" style="font-size: 0.75rem; letter-spacing: 1px; color: #6b7280;">Avg Rating</p>
                                            <h3 class="fw-bold mb-0" style="color: #1a1a1a; font-size: 3rem; line-height: 1;">{{ number_format((float)($catererProfile->average_rating ?? 0), 1) }}<span style="font-size: 1rem; color: #6b7280;">/5</span></h3>
                                        </div>
                                        <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 60px; background: #d1fae5; flex-shrink: 0;">
                                            <i class="bi bi-check-circle-fill" style="color: #10b981; font-size: 1.8rem;"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 rounded-3 overflow-hidden h-100 transition-transform" style="background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-flex-start">
                                        <div>
                                            <p class="text-muted small fw-bold text-uppercase mb-2" style="font-size: 0.75rem; letter-spacing: 1px; color: #6b7280;">Reviews</p>
                                            <h3 class="fw-bold mb-0" style="color: #1a1a1a; font-size: 3rem; line-height: 1;">{{ (int) $bookings->where('status', 'completed')->whereNotNull('review')->count() }}</h3>
                                        </div>
                                        <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 60px; background: #fff3cd; flex-shrink: 0;">
                                            <i class="bi bi-star-fill" style="color: #FF7A00; font-size: 1.8rem;"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                {{-- Recent Inquiries Section --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0" style="color: #1a1a1a; font-size: 1.1rem;">
                                <i class="bi bi-list-check me-2" style="color: #FF7A00;"></i> Recent Inquiries
                            </h5>
                            <a href="{{ url('/caterer/bookings') }}" class="text-decoration-none fw-bold small" style="color: #FF7A00;">
                                View All <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead style="background: #f9fafb;">
                                    <tr>
                                        <th class="py-3 px-3 text-muted fw-bold text-uppercase small border-0" style="font-size: 0.75rem; letter-spacing: 0.5px;">Caterer</th>
                                        <th class="py-3 px-3 text-muted fw-bold text-uppercase small border-0" style="font-size: 0.75rem; letter-spacing: 0.5px;">Date</th>
                                        <th class="py-3 px-3 text-muted fw-bold text-uppercase small border-0 text-center" style="font-size: 0.75rem; letter-spacing: 0.5px;">Feedback</th>
                                        <th class="py-3 px-3 text-muted fw-bold text-uppercase small border-0" style="font-size: 0.75rem; letter-spacing: 0.5px;">Status</th>
                                        <th class="py-3 px-3 text-muted fw-bold text-uppercase small border-0 text-end" style="font-size: 0.75rem; letter-spacing: 0.5px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bookings->take(5) as $booking)
                                        <tr style="border-bottom: 1px solid #f3f4f6;">
                                            <td class="py-3 px-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width: 36px; height: 36px; background: linear-gradient(135deg, #FF7A00, #ff9d42); color: white; font-weight: bold; font-size: 0.9rem;">
                                                        {{ strtoupper(substr($booking->user->name ?? 'G', 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-bold text-dark mb-0" style="font-size: 0.95rem;">{{ $booking->user->name ?? 'Guest User' }}</h6>
                                                        <small class="text-muted">{{ substr($booking->user->email ?? '', 0, 25) }}...</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3 px-3">
                                                <span class="fw-bold text-dark d-block" style="font-size: 0.95rem;">{{ \Carbon\Carbon::parse($booking->event_date)->format('M d') }}</span>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($booking->event_date)->diffForHumans() }}</small>
                                            </td>
                                            <td class="py-3 px-3 text-center">
                                                @php
                                                    $rating = $booking->review?->rating ?? 0;
                                                @endphp
                                                @if($rating > 0)
                                                    <div class="text-warning">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <i class="bi bi-star{{ $i <= $rating ? '-fill' : '' }}" style="color: #FF7A00; font-size: 0.85rem;"></i>
                                                        @endfor
                                                    </div>
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-3">
                                                @php
                                                    $statusConfig = [
                                                        'pending' => ['bg' => '#fef3c7', 'text' => '#d97706'],
                                                        'confirmed' => ['bg' => '#d1fae5', 'text' => '#10b981'],
                                                        'completed' => ['bg' => '#dbeafe', 'text' => '#0284c7'],
                                                        'rejected' => ['bg' => '#fee2e2', 'text' => '#dc2626'],
                                                    ];
                                                    $config = $statusConfig[$booking->status] ?? $statusConfig['pending'];
                                                @endphp
                                                <span class="badge rounded-pill px-3 py-1 fw-bold" 
                                                      style="background: {{ $config['bg'] }}; color: {{ $config['text'] }}; font-size: 0.75rem; text-transform: uppercase;">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-3 text-end">
                                                {{-- If a receipt exists, show the View button --}}
                                                @if($booking->payment_receipt_path)
                                                    <a href="{{ asset('storage/' . $booking->payment_receipt_path) }}" 
                                                       target="_blank" 
                                                       class="btn btn-sm btn-outline-primary rounded-pill px-3 me-2">
                                                       <i class="bi bi-eye"></i> View Receipt
                                                    </a>
                                                    
                                                    {{-- Button for Caterer to Approve Payment --}}
                                                    @if($booking->payment_status === 'awaiting_verification')
                                                        <form action="{{ route('bookings.update', $booking->id) }}" method="POST" class="d-inline">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="status" value="confirmed">
                                                            <input type="hidden" name="payment_status" value="partial">
                                                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">Verify & Confirm</button>
                                                        </form>
                                                    @endif
                                                @endif
                                                
                                                <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold" style="font-size: 0.8rem;">
                                                    <i class="bi bi-chat me-1"></i> Chat
                                                </a>
                                                <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-link text-dark fw-bold text-decoration-none" style="font-size: 0.8rem;">
                                                    <i class="bi bi-box-arrow-up-right"></i> Details
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                <i class="bi bi-inbox" style="font-size: 1.5rem;"></i>
                                                <p class="mt-2 mb-0 fw-bold">No inquiries yet. Start receiving bookings!</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Your Booking Journey / Steps --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4" style="color: #1a1a1a; font-size: 1.1rem;">
                            <i class="bi bi-diagram-3 me-2" style="color: #FF7A00;"></i> Your Business Journey
                        </h5>
                        
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; position: relative;">
                            @php
                                $steps = [
                                    ['num' => 1, 'title' => 'Menu Management', 'active' => true],
                                    ['num' => 2, 'title' => 'Create Packages', 'active' => true],
                                    ['num' => 3, 'title' => 'Receive Bookings', 'active' => $bookings->count() > 0],
                                    ['num' => 4, 'title' => 'Complete Events', 'active' => $bookings->where('status', 'completed')->count() > 0],
                                    ['num' => 5, 'title' => 'Earn Reviews', 'active' => $bookings->where('status', 'completed')->whereNotNull('review')->count() > 0],
                                ];
                            @endphp

                            <!-- Progress Line Background -->
                            <div style="position: absolute; top: 25px; left: 0; right: 0; height: 3px; background: #e5e7eb; z-index: 0;"></div>

                            @foreach($steps as $index => $step)
                                <div style="flex: 1; text-align: center; position: relative; z-index: 1;">
                                    <div class="d-inline-flex align-items-center justify-content-center fw-bold text-white" 
                                         style="width: 50px; height: 50px; background: {{ $step['active'] ? '#FF7A00' : '#e5e7eb' }}; 
                                                 border-radius: 50%; font-size: 1.2rem; margin: 0 auto; 
                                                 border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        {{ $step['num'] }}
                                    </div>
                                    <p class="text-muted small mb-0 mt-3" style="font-size: 0.85rem;">
                                        <span style="color: {{ $step['active'] ? '#1a1a1a' : '#9ca3af' }}; font-weight: 600; display: block; line-height: 1.4;">{{ $step['title'] }}</span>
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>


                {{-- Customer Reviews / Feedback Section --}}
                <div id="reviews" class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4" style="color: #1a1a1a; font-size: 1.1rem;">
                            <i class="bi bi-chat-left-quote me-2" style="color: #FF7A00;"></i> Customer Feedback
                        </h5>

                        <div class="row g-4">
                            @forelse($bookings->where('status', 'completed')->whereNotNull('review') as $bookingWithReview)
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm rounded-4 h-100" style="background: #f9fafb; border-left: 4px solid #FF7A00;">
                                        <div class="card-body p-4">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div class="d-flex gap-2 align-items-center">
                                                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width: 40px; height: 40px; background: linear-gradient(135deg, #FF7A00, #ff9d42); color: white; font-weight: bold;">
                                                        {{ strtoupper(substr($bookingWithReview->user->name ?? 'G', 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-bold text-dark mb-0" style="font-size: 0.95rem;">{{ $bookingWithReview->user->name }}</h6>
                                                        <small class="text-muted">{{ \Carbon\Carbon::parse($bookingWithReview->event_date)->format('M d, Y') }}</small>
                                                    </div>
                                                </div>
                                                <div class="text-warning">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="bi bi-star{{ $i <= (int)$bookingWithReview->review->rating ? '-fill' : '' }}" style="color: #FF7A00;"></i>
                                                    @endfor
                                                </div>
                                            </div>

                                            <p class="text-dark lh-base mb-3" style="font-style: italic; font-size: 0.95rem;">
                                                "{{ $bookingWithReview->review->comment }}"
                                            </p>

                                            <div class="d-flex gap-2">
                                                <a href="{{ route('bookings.show', $bookingWithReview->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold" style="font-size: 0.8rem;">
                                                    <i class="bi bi-chat me-1"></i> Reply
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="text-center py-5 px-4" style="background: #f9fafb; border-radius: 1rem; border: 2px dashed #e5e7eb;">
                                        <i class="bi bi-chat-square-text text-muted" style="font-size: 2rem;"></i>
                                        <p class="text-muted mt-3 mb-0 fw-bold">No customer reviews yet. Complete bookings to start receiving feedback.</p>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                </div>
                {{-- End of Blurred Content Container --}}
            </div>
        </div>
    </div>
</div>

{{-- Mobile Bottom Navigation --}}
<nav class="navbar navbar-expand-lg navbar-dark d-lg-none fixed-bottom" style="background: #1a1a1a; border-top: 1px solid #e5e7eb; padding: 0.5rem 0;">
    <div class="container-fluid px-3">
        <div class="d-flex justify-content-around w-100">
            <a href="{{ url('/dashboard') }}" class="nav-link text-center py-2 {{ Request::is('dashboard') ? 'text-warning' : 'text-muted' }}" style="flex: 1;">
                <i class="bi bi-grid-fill" style="font-size: 1.3rem;"></i>
                <small class="d-block mt-1" style="font-size: 0.7rem;">Dashboard</small>
            </a>
            <a href="{{ url('/caterer/bookings') }}" class="nav-link text-center py-2 text-muted" style="flex: 1;">
                <i class="bi bi-calendar-check" style="font-size: 1.3rem;"></i>
                <small class="d-block mt-1" style="font-size: 0.7rem;">Bookings</small>
            </a>
            <a href="#reviews" class="nav-link text-center py-2 text-muted" style="flex: 1;">
                <i class="bi bi-star-fill" style="font-size: 1.3rem;"></i>
                <small class="d-block mt-1" style="font-size: 0.7rem;">Reviews</small>
            </a>
            <a href="{{ route('caterer.edit') }}" class="nav-link text-center py-2 text-muted" style="flex: 1;">
                <i class="bi bi-person-fill" style="font-size: 1.3rem;"></i>
                <small class="d-block mt-1" style="font-size: 0.7rem;">Profile</small>
            </a>
        </div>
    </div>
</nav>

<style>
    .transition-transform {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .transition-transform:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(255, 122, 0, 0.1) !important;
    }

    .text-white-50 {
        color: rgba(255, 255, 255, 0.7);
    }

    .nav-link {
        transition: all 0.2s ease;
    }

    .nav-link:hover {
        color: #FF7A00 !important;
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f9fafb;
    }

    ::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }

    /* Mobile spacing fix */
    @media (max-width: 991.98px) {
        .container-fluid {
            padding-bottom: 5rem;
        }
    }

    /* Table responsiveness */
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.9rem;
        }

        .badge {
            font-size: 0.65rem !important;
        }
    }

    /* Button styles */
    .btn {
        transition: all 0.2s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
    }

    /* Link consistency */
    a {
        color: #FF7A00;
    }

    a:hover {
        color: #ff9d42;
    }
</style>

@endsection