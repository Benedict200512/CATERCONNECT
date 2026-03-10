@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4 px-lg-5" style="background-color: #f8f9fa; min-height: 100vh; font-family: 'Inter', sans-serif;">
    <div class="row g-4">
        
        {{-- Sidebar Navigation --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden sticky-top" style="top: 2rem;">
                <div class="bg-dark p-4 text-center">
                    <div class="position-relative d-inline-block mb-3">
                        <div class="bg-gradient rounded-circle d-flex align-items-center justify-content-center shadow" 
                             style="width: 90px; height: 90px; background: linear-gradient(45deg, #FF7A00, #ff9d42) !important;">
                            <span class="h2 text-white mb-0 fw-bold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        </div>
                    </div>
                    <h5 class="fw-bold text-white mb-0">Cater<span style="color: #FF7A00;">Connect</span></h5>
                    <small class="text-white-50">Administrator Access</small>
                </div>
                
                <div class="card-body p-3 bg-white">
                    <ul class="nav flex-column gap-2">
                        <li class="nav-item">
                            <a class="nav-link rounded-3 px-3 py-2 fw-semibold d-flex align-items-center bg-light text-dark shadow-sm" href="#overview">
                                <i class="bi bi-grid-fill me-3 fs-5" style="color: #FF7A00;"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-3 px-3 py-2 fw-semibold d-flex align-items-center text-muted" href="#verification">
                                <i class="bi bi-patch-check-fill me-3 fs-5"></i> Verification Queue
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-3 px-3 py-2 fw-semibold d-flex align-items-center text-muted" href="#users">
                                <i class="bi bi-people-fill me-3 fs-5"></i> User Management
                            </a>
                        </li>
                    </ul>

                    <div class="mt-4 pt-4 border-top text-center">
                        <p class="small text-muted mb-1 fw-bold">System Status</p>
                        <span class="badge rounded-pill bg-success-subtle text-success border border-success w-100 p-2">Live and Secure</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Dashboard Content --}}
        <div class="col-md-9">
            <div id="overview" class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-extrabold mb-1" style="font-family: 'Montserrat', sans-serif;">Admin <span style="color: #FF7A00;">Dashboard</span></h2>
                    <p class="text-muted mb-0">Platform performance and security overview.</p>
                </div>
                <span class="badge bg-white text-dark shadow-sm p-2 px-3 rounded-pill border fw-bold">
                    <i class="bi bi-calendar3 me-2 text-warning"></i> {{ date('M d, Y') }}
                </span>
            </div>

            {{-- 📈 Analytics Summary Cards --}}
            <div class="row g-4 mb-4">
                {{-- Total Revenue Card --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 text-white h-100" style="background: linear-gradient(45deg, #1a1a1a, #333333);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase small fw-bold opacity-75 mb-2">Total Revenue</h6>
                                <h2 class="fw-black mb-0">₱{{ number_format($totalRevenue, 2) }}</h2>
                            </div>
                            <div class="bg-white bg-opacity-25 rounded-circle p-3">
                                <i class="bi bi-wallet2 fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Community Growth Card (FIXED: Active Bookers) --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white border-start border-4 h-100" style="border-color: #FF7A00 !important;">
                        <h6 class="text-muted small fw-bold text-uppercase mb-3">Community Growth</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="fw-bold mb-0 text-dark">{{ number_format($customerCount) }}</h4>
                                <small class="text-muted">Active Bookers</small>
                            </div>
                            <div class="vr mx-2"></div>
                            <div>
                                <h4 class="fw-bold mb-0 text-dark">{{ number_format($catererCount) }}</h4>
                                <small class="text-muted">Total Caterers</small>
                            </div>
                            <div class="ms-auto bg-light rounded-pill p-3">
                                <i class="bi bi-people-fill text-dark fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Top Performer Card --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden position-relative h-100" 
                         style="background: linear-gradient(145deg, #1e1e1e, #2d2d2d);">
                        
                        <div class="position-absolute" style="top: -10px; right: -10px; opacity: 0.1; transform: rotate(15deg);">
                            <i class="bi bi-star-fill text-white" style="font-size: 5rem;"></i>
                        </div>

                        <div class="card-body p-4 position-relative" style="z-index: 1;">
                            <div class="mb-3">
                                <span class="badge rounded-pill bg-warning text-dark fw-bold px-3 py-1 shadow-sm">
                                    <i class="bi bi-trophy-fill me-1"></i> TOP RATED
                                </span>
                            </div>

                            @if($topCaterers && $topCaterers->isNotEmpty())
                                @php $top = $topCaterers->first(); @endphp
                                <div class="d-flex align-items-center">
                                    <div class="position-relative me-3">
                                        <div class="pulse-ring"></div>
                                        <img src="{{ $top->profile_picture ? asset('storage/' . $top->profile_picture) : asset('images/default-profile.png') }}" 
                                             class="rounded-circle border border-2 border-warning shadow-sm" 
                                             width="55" height="55" style="object-fit: cover;">
                                    </div>
                                    <div class="overflow-hidden">
                                        <h6 class="fw-bold text-white mb-0 text-truncate">{{ $top->business_name }}</h6>
                                        <div class="d-flex align-items-center mt-1">
                                            <span class="badge bg-warning text-dark me-2">{{ number_format($top->reviews_avg_rating ?? 0, 1) }} ★</span>
                                            <small class="text-white-50">{{ $top->confirmed_count }} Orders</small>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <p class="text-white-50 small mt-2 mb-0 fst-italic">No performer data available.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- 📋 Verification Queue --}}
            <div id="verification" class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-5">
                <div class="card-header bg-white border-0 py-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0" style="font-family: 'Montserrat', sans-serif;">Verification <span style="color: #FF7A00;">Queue</span></h5>
                        <p class="text-muted small mb-0">Business permit validation requests.</p>
                    </div>
                    <span class="badge rounded-pill px-3 py-2" style="background-color: #FF7A00; color: white;">
                        {{ $pendingCaterers->count() }} Pending
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-muted small fw-bold text-uppercase">Business Details</th>
                                <th class="py-3 text-muted small fw-bold text-uppercase">Specialty</th>
                                <th class="py-3 text-muted small fw-bold text-uppercase">Documents</th>
                                <th class="text-end pe-4 py-3 text-muted small fw-bold text-uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingCaterers as $caterer)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('storage/' . $caterer->profile_picture) }}" class="rounded-circle me-3 border" width="48" height="48" style="object-fit: cover;">
                                            <div>
                                                <div class="fw-bold text-dark">{{ $caterer->business_name }}</div>
                                                <small class="text-muted">{{ $caterer->user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border px-3 py-2 rounded-pill">{{ $caterer->specialty }}</span></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ asset('storage/' . $caterer->dti_permit) }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-bold">DTI</a>
                                            <a href="{{ asset('storage/' . $caterer->sanitary_permit) }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-bold">Sanitary</a>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <form action="{{ route('admin.approve', $caterer->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm rounded-pill px-4 fw-bold shadow-sm">Approve</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted fw-bold">No applications awaiting review.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 👥 User Monitoring --}}
            <div id="users" class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="card-header bg-white border-0 py-4 px-4">
                    <h5 class="fw-bold mb-0" style="font-family: 'Montserrat', sans-serif;">User <span style="color: #FF7A00;">Monitoring</span></h5>
                    <p class="text-muted small mb-0">Role management and account security.</p>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 text-muted py-3 small fw-bold text-uppercase">User Identity</th>
                                <th class="text-muted py-3 small fw-bold text-uppercase">Role</th>
                                <th class="text-muted py-3 small fw-bold text-uppercase">Account Status</th>
                                <th class="text-end pe-4 py-3 small fw-bold text-uppercase">Moderation</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $u)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm rounded-circle bg-light d-flex align-items-center justify-content-center me-3 fw-bold border" 
                                                 style="width: 40px; height: 40px; color: #FF7A00;">
                                                {{ strtoupper(substr($u->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <span class="fw-bold text-dark d-block">{{ $u->name }}</span>
                                                <small class="text-muted">{{ $u->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary border border-secondary px-3 py-2">
                                            {{ ucfirst($u->role) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($u->role === 'caterer' && $u->catererProfile)
                                            @php
                                                $status = $u->catererProfile->status;
                                                $badgeClass = match($status) {
                                                    'verified' => 'bg-success-subtle text-success border-success',
                                                    'suspended' => 'bg-danger-subtle text-danger border-danger',
                                                    default => 'bg-warning-subtle text-warning border-warning',
                                                };
                                            @endphp
                                            <span class="badge rounded-pill px-3 py-2 border {{ $badgeClass }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-light text-muted border px-3 py-2">System Active</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        @if($u->role === 'caterer' && $u->catererProfile)
                                            <form action="{{ route('admin.users.update', $u->id) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                @if($u->catererProfile->status == 'verified')
                                                    <button type="submit" name="suspend" value="1" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold transition-all">
                                                        <i class="bi bi-slash-circle me-1"></i> Suspend
                                                    </button>
                                                @else
                                                    <button type="submit" name="activate" value="1" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold transition-all">
                                                        <i class="bi bi-check-circle me-1"></i> Reactivate
                                                    </button>
                                                @endif
                                            </form>
                                        @else
                                            <span class="text-muted small fst-italic">Protected</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-extrabold { font-weight: 800 !important; }
    .fw-black { font-weight: 900 !important; }
    .nav-link { transition: all 0.3s ease; }
    .nav-link:hover { background-color: #f1f1f1 !important; color: #FF7A00 !important; }
    .transition-all { transition: all 0.2s ease-in-out; }
    
    .pulse-ring {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background-color: rgba(255, 193, 7, 0.3);
        animation: pulse-animation 2s infinite;
    }

    @keyframes pulse-animation {
        0% { transform: translate(-50%, -50%) scale(1); opacity: 0.8; }
        100% { transform: translate(-50%, -50%) scale(1.5); opacity: 0; }
    }

    .btn-outline-danger:hover { background-color: #dc3545; color: white !important; }
    .btn-outline-success:hover { background-color: #198754; color: white !important; }
    
    html { scroll-behavior: smooth; }
</style>
@endsection