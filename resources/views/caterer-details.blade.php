@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- Status Notifications --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Breadcrumb & Admin Quick Return --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none" style="color: #FF7A00; font-weight: 600;">Marketplace</a></li>
                <li class="breadcrumb-item active fw-bold text-uppercase" style="letter-spacing: 1px;">{{ $caterer->business_name }}</li>
            </ol>
        </nav>

        @if(Auth::check() && Auth::user()->role === 'admin')
            <a href="{{ route('dashboard') }}" class="btn btn-dark btn-sm rounded-pill px-3 shadow-sm">
                <i class="bi bi-speedometer2 me-2"></i> Return to Admin Suite
            </a>
        @endif
    </div>

    <div class="row g-5">
        {{-- Left Column: Content --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                
                {{-- Profile Picture Hero --}}
                <div class="bg-dark d-flex align-items-end" 
                     style="height: 500px; 
                            background: linear-gradient(to bottom, rgba(0,0,0,0) 40%, rgba(0,0,0,0.85) 100%), 
                            url('{{ $caterer->profile_picture ? asset('storage/' . $caterer->profile_picture) : asset('images/placeholder-caterer.jpg') }}') center/cover no-repeat;">
                    
                    <div class="p-4 p-md-5 text-white w-100">
                        <span class="badge rounded-pill px-3 py-2 mb-3 text-uppercase" style="background: #FF7A00; letter-spacing: 1px; font-weight: 800;">
                            {{ $caterer->specialty }}
                        </span>
                        <h1 class="display-4 mb-1" style="font-family: 'Montserrat', sans-serif; font-weight: 900; text-transform: uppercase; letter-spacing: -1px;">
                            {{ $caterer->business_name }}
                        </h1>
                        <p class="lead mb-0 opacity-90"><i class="bi bi-geo-alt-fill me-2" style="color: #FF7A00;"></i>{{ $caterer->location }}, Cebu</p>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center mb-5">
                        <div class="col-md-8">
                            <h3 class="fw-bold mb-3" style="font-family: 'Montserrat'; text-transform: uppercase; letter-spacing: -0.5px;">Our Culinary Story</h3>
                            <p class="text-secondary lead mb-0" style="font-size: 1.1rem; line-height: 1.6;">
                                Welcome to <strong>{{ $caterer->business_name }}</strong>. Located in the heart of <strong>{{ $caterer->location }}</strong>, 
                                we pride ourselves on our <strong>{{ $caterer->specialty }}</strong> expertise, creating unforgettable dining experiences for Cebuano celebrations.
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-4 mt-md-0">
                            <div class="p-3 rounded-4 bg-light border-0 shadow-sm d-inline-block text-center" style="min-width: 160px;">
                                <div class="text-warning fs-3 fw-bold"><i class="bi bi-star-fill"></i> 5.0</div>
                                <span class="text-muted small fw-bold text-uppercase">Verified Expert</span>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-5 opacity-25">
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h5 class="fw-800 mb-3 text-uppercase small letter-spacing-2" style="color: #FF7A00;">Service Inclusions</h5>
                            <ul class="list-unstyled">
                                <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-lg text-white bg-success rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; font-size: 0.7rem;"></i> Professional Service Team</li>
                                <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-lg text-white bg-success rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; font-size: 0.7rem;"></i> Elegant Buffet Presentation</li>
                                <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-lg text-white bg-success rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; font-size: 0.7rem;"></i> High-Quality Dinnerware</li>
                                <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-lg text-white bg-success rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; font-size: 0.7rem;"></i> Event Styling Basics</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="fw-800 mb-3 text-uppercase small letter-spacing-2" style="color: #FF7A00;">Compliance & Trust</h5>
                            <div class="vstack gap-2">
                                <div class="d-flex align-items-center p-2 bg-light rounded-3 border-start border-success border-4">
                                    <i class="bi bi-patch-check-fill text-success fs-5 me-2"></i>
                                    <span class="small fw-bold">Sanitary Permit Verified</span>
                                </div>
                                <div class="d-flex align-items-center p-2 bg-light rounded-3 border-start border-primary border-4">
                                    <i class="bi bi-building-check text-primary fs-5 me-2"></i>
                                    <span class="small fw-bold">DTI Registered Business</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Booking Card --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-lg rounded-4 p-4 sticky-top" style="top: 25px; border-top: 6px solid #FF7A00 !important;">
                <div class="mb-4">
                    <h4 class="fw-900 mb-1" style="font-family: 'Montserrat'; text-transform: uppercase;">Inquire Now</h4>
                    <p class="text-muted small">Secure your date with Cebu's finest.</p>
                </div>

                <div class="bg-dark p-3 rounded-4 mb-4 text-center shadow-sm">
                    <span class="text-white-50 d-block small fw-bold text-uppercase mb-1">Starting Rate</span>
                    <span class="display-6 fw-900 text-white">₱{{ number_format($caterer->price_per_guest, 0) }}</span>
                    <span class="text-white-50 d-block small fw-bold">PER GUEST</span>
                </div>
                
                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="caterer_profile_id" id="caterer_id" value="{{ $caterer->id }}">

                    <div class="mb-3">
                        <label class="form-label small fw-800 text-uppercase opacity-75">Event Date</label>
                        <input type="date" name="event_date" id="event_date" 
                               class="form-control form-control-lg rounded-3 border-0 bg-light @error('event_date') is-invalid @enderror" 
                               value="{{ old('event_date') }}" required style="font-size: 0.95rem;"
                               @if(Auth::check() && Auth::user()->role === 'admin') disabled @endif>
                        
                        <div id="availability-feedback" class="mt-2 d-none">
                            <div class="p-2 rounded-3 small fw-bold d-flex align-items-center" id="status-box">
                                <i id="status-icon" class="bi me-2"></i>
                                <span id="status-text"></span>
                            </div>
                        </div>

                        @error('event_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-800 text-uppercase opacity-75">Guest Count (Pax)</label>
                        <input type="number" name="pax" 
                               class="form-control form-control-lg rounded-3 border-0 bg-light @error('pax') is-invalid @enderror" 
                               placeholder="e.g. 50" value="{{ old('pax') }}" required style="font-size: 0.95rem;"
                               @if(Auth::check() && Auth::user()->role === 'admin') disabled @endif>
                        @error('pax')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @auth
                        @if(Auth::user()->role === 'admin')
                            {{-- Admin View: Disabled Button with Protocol Badge --}}
                            <div class="text-center p-3 rounded-4 bg-light border border-secondary-subtle">
                                <i class="bi bi-shield-lock text-secondary fs-4 d-block mb-1"></i>
                                <span class="small fw-bold text-uppercase text-muted">Administrative Preview</span>
                            </div>
                        @else
                            <button type="submit" id="submit-btn" class="btn btn-orange-action w-100 rounded-pill py-3 text-white fw-bold shadow-sm">
                                CHECK AVAILABILITY
                            </button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-dark w-100 rounded-pill py-3 fw-bold shadow-sm">
                            LOGIN TO BOOK
                        </a>
                    @endauth
                </form>
                
                <div class="mt-4 pt-3 border-top text-center">
                    <p class="small text-muted mb-0">
                        <i class="bi bi-shield-lock-fill me-1"></i> Your data is protected.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-800 { font-weight: 800; }
    .fw-900 { font-weight: 900; }
    .letter-spacing-2 { letter-spacing: 2px; }
    
    .btn-orange-action {
        background: #FF7A00;
        border: none;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-orange-action:hover:not(:disabled) {
        background: #1a1a1a;
        transform: translateY(-3px);
    }

    .btn-orange-action:disabled {
        background: #6c757d;
        cursor: not-allowed;
        opacity: 0.7;
    }

    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(255, 122, 0, 0.15);
        background-color: #fff !important;
    }
</style>

{{-- AJAX Script for Live Availability --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('event_date');
    
    // Disable script functionality for Admins
    if(dateInput && !dateInput.disabled) {
        dateInput.addEventListener('change', function() {
            const selectedDate = this.value;
            const catererId = document.getElementById('caterer_id').value;
            const feedback = document.getElementById('availability-feedback');
            const statusBox = document.getElementById('status-box');
            const statusIcon = document.getElementById('status-icon');
            const statusText = document.getElementById('status-text');
            const submitBtn = document.getElementById('submit-btn');

            if (!selectedDate) return;

            feedback.classList.remove('d-none');
            statusBox.className = "p-2 rounded-3 small fw-bold d-flex align-items-center bg-secondary-subtle text-muted";
            statusText.innerText = "Checking availability...";

            fetch(`/api/check-availability?caterer_id=${catererId}&date=${selectedDate}`)
                .then(response => response.json())
                .then(data => {
                    if (data.available === false) {
                        statusBox.className = "p-2 rounded-3 small fw-bold d-flex align-items-center bg-danger-subtle text-danger border border-danger-subtle";
                        statusIcon.className = "bi bi-x-circle-fill me-2";
                        statusText.innerText = "FULLY BOOKED for this date";
                        if(submitBtn) {
                            submitBtn.disabled = true;
                            submitBtn.innerText = "DATE UNAVAILABLE";
                        }
                    } else {
                        statusBox.className = "p-2 rounded-3 small fw-bold d-flex align-items-center bg-success-subtle text-success border border-success-subtle";
                        statusIcon.className = "bi bi-check-circle-fill me-2";
                        statusText.innerText = "Date is available!";
                        if(submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerText = "CHECK AVAILABILITY";
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    statusText.innerText = "Error checking date.";
                });
        });
    }
});
</script>
@endsection