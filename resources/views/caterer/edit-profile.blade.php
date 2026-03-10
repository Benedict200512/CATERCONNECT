@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-lg-5" style="background-color: #f8f9fa; min-height: 100vh;">
    <div class="row g-4">
        {{-- Sidebar Section (Consistent with Dashboard) --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden sticky-top" style="top: 100px; z-index: 1020;">
                <div class="bg-dark p-4 text-center">
                    <div class="position-relative d-inline-block mb-3">
                        <div class="bg-gradient rounded-circle d-flex align-items-center justify-content-center shadow" 
                             style="width: 90px; height: 90px; background: linear-gradient(45deg, #FF7A00, #ff9d42) !important;">
                            <span class="h2 text-white mb-0 fw-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                        </div>
                    </div>
                    <h5 class="fw-bold text-white mb-0">{{ Auth::user()->name }}</h5>
                    <small class="text-white-50 text-uppercase small" style="letter-spacing: 1px;">Business Editor</small>
                </div>
                
                <div class="card-body p-3 bg-white">
                    <ul class="nav flex-column gap-2">
                        <li class="nav-item">
                            <a class="nav-link rounded-3 px-3 py-2 fw-semibold d-flex align-items-center text-muted" href="{{ route('dashboard') }}">
                                <i class="bi bi-grid-fill me-3 fs-5"></i> Back to Dashboard
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Main Form Section --}}
        <div class="col-md-9">
            <div class="mb-4">
                <h2 class="fw-extrabold mb-1 text-uppercase" style="letter-spacing: -1px;">Edit <span style="color: #FF7A00;">Business Profile</span></h2>
                <p class="text-muted mb-0">Update your marketplace presence and pricing. Changes reflect instantly on your public profile.</p>
            </div>

            <form action="{{ route('caterer.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-2"><i class="bi bi-info-circle me-2 text-warning"></i> General Information</h5>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Business Name</label>
                        <input type="text" name="business_name" class="form-control form-control-lg border-2" value="{{ $caterer->business_name }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Specialty / Cuisine Type</label>
                            <input type="text" name="specialty" class="form-control border-2" value="{{ $caterer->specialty }}" placeholder="e.g. Filipino, Italian, Buffet" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Starting Price Per Guest (₱)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-2">₱</span>
                                <input type="number" name="price_per_guest" class="form-control border-2" value="{{ $caterer->price_per_guest }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted text-uppercase">Service Location / Office Address</label>
                        <input type="text" name="location" class="form-control border-2" value="{{ $caterer->location }}" required>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-2"><i class="bi bi-image me-2 text-warning"></i> Marketplace Branding</h5>
                    
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            <label class="form-label small fw-bold text-muted text-uppercase d-block">Current Image</label>
                            <div class="rounded-4 shadow-sm border overflow-hidden mx-auto" style="width: 120px; height: 120px;">
                                <img src="{{ asset('storage/' . $caterer->profile_picture) }}" class="w-100 h-100 object-fit-cover" alt="Profile">
                            </div>
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-bold text-muted text-uppercase">Update Profile Branding</label>
                            <input type="file" name="profile_picture" class="form-control border-2">
                            <div class="form-text mt-2 small">Recommended: Square image (1:1), high resolution. This image is the first thing customers see in the directory.</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check me-1"></i> Permits and Verification status are managed by Administrators.
                    </div>
                    <button type="submit" class="btn btn-dark rounded-pill px-5 py-2 fw-bold text-uppercase shadow-sm">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .fw-extrabold { font-weight: 800 !important; }
    .form-control:focus { border-color: #FF7A00; box-shadow: 0 0 0 0.25 mil rem rgba(255, 122, 0, 0.1); }
    .nav-link:hover { background-color: #fff8f2 !important; color: #FF7A00 !important; }
</style>
@endsection