@extends('layouts.app')

@section('content')
<div class="caterconnect-page" style="background-color: var(--color-bg, #fafbfc); min-height: 100vh;">
    <div class="container-fluid py-3 px-lg-4">
        {{-- Breadcrumb Navigation --}}
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb" style="font-size: 0.8rem; background: transparent; padding: 0;">
                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}" style="color: var(--color-text-muted, #888888); text-decoration: none;">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>
                <li class="breadcrumb-item active" style="color: var(--color-primary, #F77F00); font-weight: 600;">
                    Dashboard
                </li>
            </ol>
        </nav>

        <div class="row g-3">
            {{-- Sidebar Section --}}
            <div class="col-lg-3">
                <div class="card-standard rounded-lg overflow-hidden sticky-top" style="top: 2rem; z-index: 1020;">
                    {{-- Profile Card --}}
                    <div class="bg-dark p-3 text-center">
                        <div class="position-relative d-inline-block mb-2">
                            <div class="avatar-lg rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 65px; height: 65px; background: linear-gradient(135deg, var(--color-primary, #F77F00) 0%, var(--color-primary-light, #FCBF49) 100%); box-shadow: 0 4px 12px rgba(247, 127, 0, 0.2);">
                                <span class="fw-700" style="font-size: 1.6rem; color: white;">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                        </div>
                        <h6 class="fw-700 text-white mb-0" style="font-size: 0.9rem;">{{ $user->name }}</h6>
                        <small class="text-white-50 d-block text-truncate px-2" style="font-size: 0.8rem;">{{ $user->email }}</small>
                    </div>
                    
                    {{-- Navigation Items --}}
                    <div class="p-3 bg-white">
                        <ul class="nav flex-column gap-0 mb-3">
                            <li class="nav-item">
                                <a class="nav-link sidebar-nav-item {{ Request::is('dashboard') ? 'active' : '' }}" 
                                   href="{{ url('/dashboard') }}" style="padding: 0.4rem 0.6rem; font-size: 0.9rem;">
                                    <i class="bi bi-grid-fill me-2" style="font-size: 1rem;"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link sidebar-nav-item" href="#inquiries" style="padding: 0.4rem 0.6rem; font-size: 0.9rem;">
                                    <i class="bi bi-calendar2-check-fill me-2" style="font-size: 1rem;"></i>
                                    <span>My Bookings</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link sidebar-nav-item" href="#" style="padding: 0.4rem 0.6rem; font-size: 0.9rem;">
                                    <i class="bi bi-person-fill me-2" style="font-size: 1rem;"></i>
                                    <span>Profile</span>
                                </a>
                            </li>
                        </ul>

                        {{-- Sidebar Divider --}}
                        <hr class="my-2" style="border-color: var(--color-border, #e1e8ed);">

                        {{-- Caterer CTA --}}
                        @if($user->role !== 'caterer')
                            <div class="p-2 rounded-lg bg-light border mb-2" style="border-color: var(--color-border, #e1e8ed);">
                                <p class="text-muted mb-2 fw-500" style="font-size: 0.8rem;">Ready to monetize your kitchen?</p>
                                <a href="{{ url('/become-caterer') }}" class="btn btn-primary w-100 rounded-lg fw-600 transition-all" style="font-size: 0.8rem; padding: 0.4rem 0.8rem;">
                                    <i class="bi bi-rocket me-1"></i> Become a Caterer
                                </a>
                            </div>
                        @endif

                        {{-- Sidebar Footer --}}
                        <div class="pt-2" style="font-size: 0.8rem; border-top: 1px solid var(--color-border, #e1e8ed);">
                            <a href="#" class="d-block text-muted text-decoration-none mb-1 transition-all">
                                <i class="bi bi-question-circle me-1"></i> Help & Support
                            </a>
                            <a href="#" class="d-block text-muted text-decoration-none mb-1 transition-all">
                                <i class="bi bi-file-text me-1"></i> Terms & Privacy
                            </a>
                            <a href="#" class="d-block text-muted text-decoration-none transition-all">
                                <i class="bi bi-info-circle me-1"></i> FAQ
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main Content Section --}}
            <div class="col-lg-9">
                {{-- Header Section --}}
                <div class="d-flex justify-content-between align-items-end mb-3">
                    <div>
                        <h1 class="fw-700 mb-1" style="font-size: 1.7rem; color: var(--color-text, #1a1a1a);">
                            Customer <span style="color: var(--color-primary, #F77F00);">Dashboard</span>
                        </h1>
                        <p class="text-muted mb-0" style="font-size: 0.9rem;">Welcome back, <strong>{{ explode(' ', $user->name)[0] }}!</strong> Here's your event booking overview.</p>
                    </div>
                    <div class="mt-2 mt-md-0">
                        <span class="badge-status" style="background: var(--color-success, #198754); color: white; padding: 0.4rem 0.8rem; border-radius: 20px; font-weight: 600; font-size: 0.8rem;">
                            <i class="bi bi-patch-check-fill me-1"></i> Account Active
                        </span>
                    </div>
                </div>

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert-toast success mb-3" style="background-color: #d1f7e5; border-left: 4px solid var(--color-success, #198754); padding: 0.8rem; border-radius: 8px; display: flex; align-items: center; animation: slideInRight 0.3s ease; font-size: 0.9rem;">
                        <i class="bi bi-check-circle-fill me-2" style="color: var(--color-success, #198754); font-size: 1.1rem; flex-shrink: 0;"></i>
                        <span style="color: #155724; font-weight: 500;">{{ session('success') }}</span>
                    </div>
                @endif

                {{-- COMPLETION & REVIEWS STATS AT TOP --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="card-standard rounded-lg p-3 h-100 stat-card" style="border-top: 3px solid var(--color-info, #0d6efd);">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon" style="width: 40px; height: 40px; background: rgba(13, 110, 253, 0.1); color: var(--color-info, #0d6efd); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 0.8rem; flex-shrink: 0;">
                                    <i class="bi bi-calendar3" style="font-size: 0.95rem;"></i>
                                </div>
                                <div>
                                    <small class="text-muted fw-600 text-uppercase d-block mb-0" style="font-size: 0.7rem;">Total Bookings</small>
                                    <h3 class="fw-700 mb-0" style="font-size: 1.4rem; color: var(--color-text, #1a1a1a);">{{ (int) $bookings->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card-standard rounded-lg p-3 h-100 stat-card" style="border-top: 3px solid var(--color-success, #198754);">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon" style="width: 40px; height: 40px; background: rgba(25, 135, 84, 0.1); color: var(--color-success, #198754); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 0.8rem; flex-shrink: 0;">
                                    <i class="bi bi-check-circle" style="font-size: 0.95rem;"></i>
                                </div>
                                <div>
                                    <small class="text-muted fw-600 text-uppercase d-block mb-0" style="font-size: 0.7rem;">Completed</small>
                                    <h3 class="fw-700 mb-0" style="font-size: 1.4rem; color: var(--color-text, #1a1a1a);">{{ (int) $bookings->where('status', 'completed')->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card-standard rounded-lg p-3 h-100 stat-card" style="border-top: 3px solid var(--color-warning, #ffc107);">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon" style="width: 40px; height: 40px; background: rgba(255, 193, 7, 0.1); color: var(--color-warning, #ffc107); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 0.8rem; flex-shrink: 0;">
                                    <i class="bi bi-star-fill" style="font-size: 0.95rem;"></i>
                                </div>
                                <div>
                                    <small class="text-muted fw-600 text-uppercase d-block mb-0" style="font-size: 0.7rem;">Reviews Made</small>
                                    <h3 class="fw-700 mb-0" style="font-size: 1.4rem; color: var(--color-text, #1a1a1a);">{{ (int) $bookings->whereNotNull('review')->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RECENT INQUIRIES TABLE AT TOP --}}
                <div id="inquiries" class="card-standard rounded-lg overflow-hidden mb-3">
                    <div class="card-header bg-white border-bottom p-3">
                        <h5 class="fw-700 mb-0" style="font-size: 1rem;">
                            <i class="bi bi-list-check me-2" style="color: var(--color-primary, #F77F00);"></i> Recent Inquiries
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="border-collapse: separate; border-spacing: 0; font-size: 0.9rem;">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3 py-2 fw-700 text-uppercase" style="font-size: 0.75rem; color: var(--color-text-muted, #888888); border-bottom: 2px solid var(--color-border, #e1e8ed);">Caterer</th>
                                    <th class="py-2 fw-700 text-uppercase" style="font-size: 0.75rem; color: var(--color-text-muted, #888888); border-bottom: 2px solid var(--color-border, #e1e8ed);">Date</th>
                                    <th class="py-2 fw-700 text-uppercase" style="font-size: 0.75rem; color: var(--color-text-muted, #888888); border-bottom: 2px solid var(--color-border, #e1e8ed);">Feedback</th>
                                    <th class="text-center py-2 fw-700 text-uppercase" style="font-size: 0.75rem; color: var(--color-text-muted, #888888); border-bottom: 2px solid var(--color-border, #e1e8ed);">Status</th>
                                    <th class="text-end pe-3 py-2 fw-700 text-uppercase" style="font-size: 0.75rem; color: var(--color-text-muted, #888888); border-bottom: 2px solid var(--color-border, #e1e8ed);">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $booking)
                                    <tr style="background-color: {{ ($loop->index % 2 == 0) ? 'white' : 'var(--color-bg, #fafbfc)' }}; border-bottom: 1px solid var(--color-border, #e1e8ed);">
                                        <td class="ps-3 py-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-sm rounded-circle" 
                                                     style="width: 32px; height: 32px; background: linear-gradient(135deg, var(--color-primary, #F77F00), var(--color-primary-light, #FCBF49)); display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: white; font-weight: 600; font-size: 0.85rem;">
                                                    {{ strtoupper(substr($booking->catererProfile->business_name ?? 'C', 0, 1)) }}
                                                </div>
                                                <span class="fw-600 text-dark" style="font-size: 0.9rem;">{{ Str::limit($booking->catererProfile->business_name ?? 'N/A', 15) }}</span>
                                            </div>
                                        </td>
                                        <td class="py-2">
                                            <div class="d-flex flex-column">
                                                <span class="fw-600 text-dark" style="font-size: 0.9rem;">{{ \Carbon\Carbon::parse($booking->event_date)->format('M d') }}</span>
                                                <small class="text-muted" style="font-size: 0.8rem;">{{ \Carbon\Carbon::parse($booking->event_date)->diffForHumans() }}</small>
                                            </div>
                                        </td>
                                        <td class="py-2">
                                            @if($booking->review)
                                                <div class="d-flex flex-column">
                                                    <div class="text-warning" style="font-size: 0.85rem;">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <i class="bi bi-star{{ $i <= (int)$booking->review->rating ? '-fill' : '' }}" style="font-size: 0.8rem;"></i>
                                                        @endfor
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted small" style="font-size: 0.8rem;">—</span>
                                            @endif
                                        </td>
                                        <td class="text-center py-2">
                                            @php
                                                $statusColor = match($booking->status) {
                                                    'completed' => 'rgba(13, 110, 253, 0.1)',
                                                    'pending' => 'rgba(255, 193, 7, 0.1)',
                                                    'confirmed' => 'rgba(25, 135, 84, 0.1)',
                                                    'rejected', 'canceled' => 'rgba(220, 53, 69, 0.1)',
                                                    default => 'rgba(108, 117, 125, 0.1)',
                                                };
                                                $statusTextColor = match($booking->status) {
                                                    'completed' => 'var(--color-info, #0d6efd)',
                                                    'pending' => 'var(--color-warning, #ffc107)',
                                                    'confirmed' => 'var(--color-success, #198754)',
                                                    'rejected', 'canceled' => 'var(--color-danger, #dc3545)',
                                                    default => 'var(--color-text-muted, #888888)',
                                                };
                                            @endphp
                                            <span class="badge" style="background: {{ $statusColor }}; color: {{ $statusTextColor }}; padding: 0.3rem 0.6rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                                                {{ strtoupper($booking->status) }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-3 py-2">
                                            <div class="d-flex justify-content-end gap-1">
                                                @if($booking->status === 'completed' && !$booking->review)
                                                    <button class="btn btn-sm rounded-lg px-2 fw-600 transition-all" 
                                                            style="background: var(--color-warning, #ffc107); color: white; border: none; font-size: 0.75rem; padding: 0.3rem 0.6rem;"
                                                            data-bs-toggle="modal" data-bs-target="#reviewModal{{ (int) $booking->id }}">
                                                        <i class="bi bi-star-fill me-1"></i> Rate
                                                    </button>
                                                @endif
                                                <a href="{{ route('bookings.show', (int) $booking->id) }}" 
                                                   class="btn btn-sm rounded-lg px-2 fw-600 transition-all" 
                                                   style="background: white; color: var(--color-primary, #F77F00); border: 1px solid var(--color-border, #e1e8ed); font-size: 0.75rem; padding: 0.3rem 0.6rem;">
                                                    <i class="bi bi-chat-dots-fill me-1"></i> Chat
                                                </a>
                                                <button class="btn btn-sm rounded-lg px-2 fw-600 transition-all" 
                                                        style="background: white; color: var(--color-text, #1a1a1a); border: 1px solid var(--color-border, #e1e8ed); font-size: 0.75rem; padding: 0.3rem 0.6rem;"
                                                        data-bs-toggle="modal" data-bs-target="#detailsModal{{ (int) $booking->id }}">
                                                    <i class="bi bi-eye-fill me-1"></i> Details
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="bi bi-inbox" style="font-size: 1.5rem; color: var(--color-text-muted, #888888); opacity: 0.5;"></i>
                                            <p class="text-muted fw-600 mt-2 mb-0" style="font-size: 0.9rem;">No inquiries found. Start booking your first event!</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Booking Progress Bar --}}
                <div class="card-standard rounded-lg mb-3 p-3">
                    <h6 class="fw-600 mb-3" style="font-size: 0.9rem; color: var(--color-text, #1a1a1a);">
                        <i class="bi bi-diagram-3 me-2" style="color: var(--color-primary, #F77F00);"></i> Your Booking Journey
                    </h6>
                    <div class="progress-steps d-flex justify-content-between align-items-center">
                        @php $steps = ['Select Caterer', 'Choose Package', 'Event Details', 'Payment', 'Confirmation']; @endphp
                        @foreach($steps as $index => $step)
                            <div class="text-center flex-grow-1">
                                <div class="progress-step-circle" style="background: {{ $index <= 2 ? 'var(--color-primary, #F77F00)' : 'var(--color-bg-light, #f1f3f5)' }}; color: {{ $index <= 2 ? 'white' : 'var(--color-text-muted, #888888)' }}; width: 32px; height: 32px; margin: 0 auto 6px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.9rem;">
                                    {{ $index + 1 }}
                                </div>
                                <small class="d-block text-muted" style="font-size: 0.75rem;">{{ $step }}</small>
                            </div>
                            @if($index < count($steps) - 1)
                                <div class="progress-connector" style="flex-grow: 1; height: 2px; background: {{ $index < 2 ? 'var(--color-primary, #F77F00)' : 'var(--color-bg-light, #f1f3f5)' }}; margin: 0 0.6rem 1rem;"></div>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Platform Spotlight Section --}}
                @isset($topPerformer)
                <div class="card-standard rounded-lg mb-3 overflow-hidden position-relative spotlight-card">
                    <div class="row g-0 align-items-stretch">
                        <div class="spotlight-circle"></div>
                        
                        <div class="col-md-5 spotlight-gradient d-flex align-items-center justify-content-center p-3 p-lg-4">
                            <div class="text-center text-white z-1">
                                <div class="mb-2">
                                    <i class="bi bi-trophy-fill" style="font-size: 2.5rem; animation: float 3s ease-in-out infinite; filter: drop-shadow(0 8px 12px rgba(0, 0, 0, 0.15));"></i>
                                </div>
                                <h5 class="fw-600 text-uppercase mb-2" style="letter-spacing: 0.08em; font-size: 0.85rem;">Platform Star</h5>
                                <div class="badge" style="background: white; color: #1a1a1a; padding: 0.3rem 0.6rem; border-radius: 20px; font-size: 0.7rem; font-weight: 600; display: inline-block;">
                                    TOP PERFORMER 2026
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-7 bg-white">
                            <div class="p-3 p-lg-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <span class="fw-600 small text-uppercase mb-1 d-block" style="color: var(--color-primary, #F77F00); font-size: 0.7rem;">Spotlight On</span>
                                        <h3 class="fw-700 mb-0" style="font-size: 1.4rem; color: var(--color-text, #1a1a1a);">{{ $topPerformer->business_name }}</h3>
                                    </div>
                                    <span class="badge" style="background: var(--color-text, #1a1a1a); color: white; padding: 0.3rem 0.6rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">
                                        <i class="bi bi-patch-check-fill me-1"></i> Verified
                                    </span>
                                </div>
                                
                                <p class="text-muted mb-3" style="font-size: 0.9rem; line-height: 1.5;">
                                    {{ Str::limit($topPerformer->description, 100) }}
                                </p>

                                {{-- Price Range --}}
                                <div class="mb-3 p-2 rounded-lg" style="background: var(--color-bg-light, #f1f3f5);">
                                    <small class="text-muted d-block fw-600 mb-0" style="font-size: 0.75rem;">PRICE RANGE</small>
                                    <strong style="color: var(--color-primary, #F77F00); font-size: 1rem;">₱{{ number_format($topPerformer->price_per_guest ?? 0, 0) }} per guest</strong>
                                </div>
                                
                                <div class="row g-2 mb-3">
                                    <div class="col-auto">
                                        <div class="d-flex align-items-center">
                                            <div class="stat-icon bg-warning-subtle text-warning me-2" style="width: 40px; height: 40px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-star-fill" style="font-size: 0.9rem;"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block fw-500" style="font-size: 0.75rem;">Avg Rating</small>
                                                <span class="fw-700" style="font-size: 1.1rem; color: var(--color-text, #1a1a1a);">{{ number_format((float)($topPerformer->average_rating ?? 0), 1) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="d-flex align-items-center">
                                            <div class="stat-icon bg-success-subtle text-success me-2" style="width: 40px; height: 40px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-graph-up-arrow" style="font-size: 0.9rem;"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block fw-500" style="font-size: 0.75rem;">Success Rate</small>
                                                <span class="fw-700" style="font-size: 1.1rem; color: var(--color-text, #1a1a1a);">100%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row g-2">
                                    <div class="col-6">
                                        <a href="{{ route('caterer.details', $topPerformer->id) }}" 
                                           class="btn btn-primary w-100 rounded-lg fw-600 transition-all" style="font-size: 0.85rem; padding: 0.5rem;">
                                            <i class="bi bi-arrow-right me-1"></i> View
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <button class="btn btn-secondary w-100 rounded-lg fw-600 transition-all" style="font-size: 0.85rem; padding: 0.5rem;" data-bs-toggle="modal" data-bs-target="#quickBookModal">
                                            <i class="bi bi-lightning-fill me-1"></i> Quick Book
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endisset

                {{-- UPDATED: Recommendations Section with Profile Pictures --}}
                <div class="mb-3">
                    <div class="d-flex align-items-center mb-3 pb-2" style="border-bottom: 1px solid var(--color-border, #e1e8ed);">
                        <h5 class="fw-700 mb-0" style="font-size: 1rem; color: var(--color-text, #1a1a1a);">
                            <i class="bi bi-star me-1" style="color: var(--color-primary, #F77F00);"></i> Recommended
                        </h5>
                        <div class="ms-auto">
                            <a href="{{ route('caterers.index') }}" class="small fw-600 text-decoration-none transition-all" style="color: var(--color-primary, #F77F00); font-size: 0.85rem;">
                                View All <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                    <div class="row g-3">
                        @forelse($recommendedCaterers ?? [] as $rec)
                            <div class="col-md-4">
                                <div class="card-standard rounded-lg h-100 overflow-hidden hover-lift transition-all">
                                    {{-- Caterer Profile Picture (UPDATED) --}}
                                    <div style="height: 120px; background: linear-gradient(135deg, var(--color-primary, #F77F00) 0%, var(--color-primary-light, #FCBF49) 100%); display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
                                        @if($rec->profile_picture)
                                            <img src="{{ asset('storage/' . $rec->profile_picture) }}" 
                                                 alt="{{ $rec->business_name }}" 
                                                 style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--color-primary, #F77F00) 0%, var(--color-primary-light, #FCBF49) 100%);">
                                                <i class="bi bi-building" style="font-size: 2.5rem; color: rgba(255,255,255,0.6);"></i>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="p-3">
                                        {{-- Business Name and Specialty (UPDATED) --}}
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div style="flex: 1; margin-right: 0.5rem;">
                                                <div class="d-flex align-items-center gap-1 mb-1">
                                                    <h6 class="fw-600 text-dark mb-0" style="font-size: 0.95rem; word-break: break-word;">{{ $rec->business_name }}</h6>
                                                    @if($rec->status === 'verified')
                                                        <i class="bi bi-patch-check-fill" style="color: #10b981; font-size: 0.85rem;" title="Verified Caterer"></i>
                                                    @endif
                                                </div>
                                                <small class="text-muted d-block" style="font-size: 0.8rem;">{{ $rec->specialty ?? 'Catering Services' }}</small>
                                            </div>
                                            <span class="badge" style="background: rgba(255, 193, 7, 0.1); color: var(--color-warning, #ffc107); padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.8rem; font-weight: 600; white-space: nowrap; flex-shrink: 0;">
                                                <i class="bi bi-star-fill me-1"></i> {{ number_format((float)($rec->average_rating ?? 0), 1) }}
                                            </span>
                                        </div>

                                        {{-- Location and Details --}}
                                        <div class="mb-2 d-flex gap-2 flex-wrap">
                                            @if($rec->location)
                                                <span class="badge-tag" style="background: var(--color-bg-light, #f1f3f5); color: var(--color-text-muted, #888888); padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: 500;">
                                                    <i class="bi bi-geo-alt me-1" style="font-size: 0.7rem;"></i>{{ $rec->location }}
                                                </span>
                                            @endif
                                        </div>

                                        <p class="text-muted small mb-2 line-clamp-2" style="min-height: 2rem; font-size: 0.85rem;">{{ $rec->description }}</p>

                                        {{-- Price Per Guest (UPDATED) --}}
                                        <div class="mb-2 p-2 rounded-lg" style="background: var(--color-bg-light, #f1f3f5);">
                                            <small class="text-muted d-block fw-600 mb-0" style="font-size: 0.75rem;">PRICE PER GUEST</small>
                                            <strong style="color: var(--color-primary, #F77F00); font-size: 0.95rem;">₱{{ number_format((int)($rec->price_per_guest ?? 0), 0) }}</strong>
                                        </div>

                                        <a href="{{ route('caterer.details', $rec->id) }}" class="btn btn-primary w-100 rounded-lg fw-600 transition-all" style="font-size: 0.8rem; padding: 0.4rem;">
                                            Book Now <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="p-3 bg-white rounded-lg border text-center text-muted" style="border: 1px dashed var(--color-border, #e1e8ed); font-size: 0.9rem;">
                                    <i class="bi bi-inbox" style="font-size: 1.5rem; color: var(--color-text-muted, #888888); opacity: 0.5;"></i>
                                    <p class="mt-2 mb-0">Browse our top caterers to see recommendations here!</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODALS SECTION --}}
@foreach($bookings as $booking)
    <div class="modal fade" id="detailsModal{{ (int) $booking->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-lg" style="box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="fw-700 mb-0">Booking <span style="color: var(--color-primary, #F77F00);">Summary</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    @if($booking->status === 'rejected')
                        <div class="p-3 rounded-lg mb-4 border" style="background: rgba(220, 53, 69, 0.1); border-color: var(--color-danger, #dc3545) !important;">
                            <h6 class="small fw-600 text-uppercase mb-2" style="color: var(--color-danger, #dc3545);">
                                <i class="bi bi-exclamation-octagon-fill me-1"></i> Rejection Reason
                            </h6>
                            <p class="mb-0 text-dark" style="font-size: 0.95rem;">{{ $booking->rejection_reason ?? 'The caterer did not provide a specific reason.' }}</p>
                        </div>
                    @endif

                    <div class="p-4 rounded-lg mb-4 border text-center" style="background: var(--color-bg-light, #f1f3f5); border-color: var(--color-border, #e1e8ed) !important;">
                        <h6 class="text-muted small fw-600 text-uppercase mb-2" style="font-size: 0.8rem;">Estimated Total</h6>
                        <h2 class="fw-700 mb-0" style="color: var(--color-primary, #F77F00); font-size: 2rem;">₱{{ number_format((int)$booking->pax * ($booking->catererProfile->price_per_guest ?? 0), 2) }}</h2>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="p-3 border rounded-lg text-center h-100" style="border-color: var(--color-border, #e1e8ed) !important;">
                                <small class="text-muted d-block text-uppercase fw-600 mb-1" style="font-size: 0.75rem;">Guests</small>
                                <span class="fw-700" style="font-size: 1.3rem; color: var(--color-text, #1a1a1a);">{{ (int) $booking->pax }}</span>
                                <span class="text-muted small"> Pax</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 border rounded-lg text-center h-100" style="border-color: var(--color-border, #e1e8ed) !important;">
                                <small class="text-muted d-block text-uppercase fw-600 mb-1" style="font-size: 0.75rem;">Event Date</small>
                                <span class="fw-700 text-truncate d-block" style="font-size: 1rem; color: var(--color-text, #1a1a1a);">{{ \Carbon\Carbon::parse($booking->event_date)->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('bookings.show', (int) $booking->id) }}" class="btn btn-primary w-100 rounded-lg fw-600 py-2 transition-all" style="font-size: 0.95rem;">
                        OPEN CHAT & DETAILS <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($booking->status === 'completed' && !$booking->review)
        @include('partials.review-modals', ['booking' => $booking])
    @endif
@endforeach

<style>
    :root {
        --color-primary: #F77F00;
        --color-primary-light: #FCBF49;
        --color-text: #1a1a1a;
        --color-text-secondary: #555555;
        --color-text-muted: #888888;
        --color-bg: #fafbfc;
        --color-bg-light: #f1f3f5;
        --color-bg-white: #ffffff;
        --color-border: #e1e8ed;
        --color-success: #198754;
        --color-warning: #ffc107;
        --color-danger: #dc3545;
        --color-info: #0d6efd;
        --shadow-sm: 0px 2px 8px rgba(0, 0, 0, 0.04);
        --shadow-md: 0px 4px 12px rgba(0, 0, 0, 0.08);
    }

    /* Typography */
    .fw-700 { font-weight: 700 !important; }
    .fw-600 { font-weight: 600 !important; }
    .fw-500 { font-weight: 500 !important; }
    h1 { font-size: 2rem; font-weight: 700; line-height: 1.2; }
    h2 { font-size: 1.5rem; font-weight: 700; line-height: 1.3; }
    h3 { font-size: 1.25rem; font-weight: 600; line-height: 1.4; }
    h4 { font-size: 1.1rem; font-weight: 600; }
    h5 { font-size: 1rem; font-weight: 600; }
    h6 { font-size: 0.95rem; font-weight: 600; }
    body { font-size: 0.95rem; font-weight: 400; line-height: 1.6; color: var(--color-text); }
    small { font-size: 0.85rem; }

    /* Cards */
    .card-standard {
        border: none;
        border-radius: 12px;
        background: white;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
    }

    .card-standard:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    /* Buttons */
    .btn-primary {
        background: var(--color-primary);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(247, 127, 0, 0.2);
    }

    .btn-primary:hover {
        background: #e66e00;
        box-shadow: 0 6px 16px rgba(247, 127, 0, 0.3);
        transform: translateY(-2px);
        color: white !important;
    }

    .btn-secondary {
        background: transparent;
        color: var(--color-primary);
        border: 2px solid var(--color-primary);
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background: var(--color-primary);
        color: white;
    }

    /* Sidebar Navigation */
    .sidebar-nav-item {
        border-radius: 12px;
        padding: 0.5rem 0.75rem;
        font-weight: 500;
        font-size: 0.95rem;
        color: var(--color-text-muted);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    .sidebar-nav-item:hover {
        background-color: var(--color-bg-light);
        color: var(--color-primary) !important;
    }

    .sidebar-nav-item.active {
        background-color: var(--color-bg-light);
        color: var(--color-text) !important;
        font-weight: 600;
    }

    /* Hover & Animations */
    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    .transition-all:hover {
        opacity: 0.95;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-12px); }
    }

    .floating-icon {
        animation: float 3s ease-in-out infinite;
    }

    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    /* Spotlight */
    .spotlight-card {
        background: white;
        border: 1px solid rgba(0, 0, 0, 0.04);
    }

    .spotlight-gradient {
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%);
        position: relative;
    }

    .spotlight-circle {
        position: absolute;
        top: -60px;
        right: -60px;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        z-index: 0;
    }

    /* Tables */
    .table-hover tbody tr {
        transition: background-color 0.15s ease;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(247, 127, 0, 0.03) !important;
    }

    /* Breadcrumb */
    .breadcrumb {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .breadcrumb-item {
        display: inline-block;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        display: inline-block;
        padding: 0 0.5rem;
        color: var(--color-text-muted);
        content: "/";
    }

    .breadcrumb-item.active {
        color: var(--color-primary);
        font-weight: 600;
    }

    /* Progress Steps */
    .progress-steps {
        position: relative;
    }

    .progress-step-circle {
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .progress-connector {
        transition: background 0.3s ease;
    }

    /* Utility */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .z-1 { z-index: 1; }

    /* Responsive */
    @media (max-width: 768px) {
        h1 { font-size: 1.5rem; }
        .sidebar-nav-item { font-size: 0.9rem; }
        .card-standard { border-radius: 10px; }
        .btn-primary, .btn-secondary { border-radius: 10px; font-size: 0.85rem; }
    }
</style>
@endsection