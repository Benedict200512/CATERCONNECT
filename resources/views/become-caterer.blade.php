@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4 p-4 p-lg-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold">Register your <span style="color: #FF7A00;">Catering Business</span></h3>
                    <p class="text-muted">Join the Cebuano culinary marketplace. Verification usually takes 24-48 hours.</p>
                </div>
                
                <form action="{{ url('/become-caterer') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-4">
                        {{-- Business Profile Section --}}
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-uppercase">Business Name</label>
                            <input type="text" name="business_name" class="form-control rounded-3" placeholder="Enter business name" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-uppercase">Profile Picture</label>
                            <input type="file" name="profile_picture" class="form-control rounded-3" accept="image/*" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-uppercase">Primary Location (Cebu)</label>
                            <select name="location" class="form-select rounded-3">
                                <option>Cebu City</option>
                                <option>Mandaue City</option>
                                <option>Lapu-Lapu City</option>
                                <option>Talisay City</option>
                                <option>Naga City</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-uppercase">Specialty</label>
                            <input type="text" name="specialty" class="form-control rounded-3" placeholder="e.g. Filipino, Lechon, Seafood">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-uppercase">Price per Guest (₱)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">₱</span>
                                <input type="number" name="price_per_guest" class="form-control rounded-3 border-start-0" placeholder="0.00" min="1" step="0.01" required>
                            </div>
                            <small class="text-muted italic">Set your starting base price per person.</small>
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        {{-- Verification Documents Section --}}
                        <h6 class="fw-bold mb-0 text-dark">Business Verification Documents</h6>
                        <p class="small text-muted mb-3">Please upload clear copies of your legal documents (PDF or Image).</p>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-4 bg-light">
                                <label class="form-label small fw-bold"><i class="bi bi-file-earmark-text me-1"></i> Sanitary Permit</label>
                                <input type="file" name="sanitary_permit" class="form-control bg-white" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-4 bg-light">
                                <label class="form-label small fw-bold"><i class="bi bi-building-check me-1"></i> DTI Permit</label>
                                <input type="file" name="dti_permit" class="form-control bg-white" required>
                            </div>
                        </div>

                        <div class="col-12 mt-5">
                            <button type="submit" class="btn w-100 rounded-pill py-3 text-white fw-bold shadow-sm" style="background: #FF7A00;">
                                SUBMIT APPLICATION FOR REVIEW
                            </button>
                            <p class="text-center small text-muted mt-3">
                                By submitting, you agree to CaterConnect's Terms of Service and Privacy Policy.
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .form-label {
        letter-spacing: 0.5px;
        color: #555;
    }
    .form-control:focus, .form-select:focus {
        border-color: #FF7A00;
        box-shadow: 0 0 0 0.25 margin rgba(255, 122, 0, 0.1);
    }
</style>
@endsection