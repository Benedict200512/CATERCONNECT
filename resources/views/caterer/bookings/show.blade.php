@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-lg-5" style="background-color: #f8f9fa; min-height: 100vh;">
    {{-- Header Navigation --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ url('/dashboard') }}" class="btn btn-white border shadow-sm rounded-circle me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="fw-bold mb-0">Event <span style="color: #FF7A00;">Collaboration</span></h4>
                <small class="text-muted fw-medium">Ref: #BKG-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</small>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="d-flex gap-2">
            @if(auth()->user()->role === 'caterer' && $booking->status === 'pending')
                <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="btn btn-dark rounded-pill px-4 shadow-sm">Confirm Booking</button>
                </form>
                <button type="button" class="btn btn-outline-danger rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#rejectModal">Reject</button>
            @elseif($booking->status === 'confirmed')
                <span class="badge rounded-pill px-4 py-2 bg-success-subtle text-success border border-success fw-bold">
                    <i class="bi bi-check2-circle me-1"></i> Confirmed
                </span>
            @endif
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Column: Event Summary Card --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top" style="top: 2rem;">
                <div class="p-4 text-white" style="background: linear-gradient(135deg, #212529 0%, #343a40 100%);">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-white text-dark rounded-pill px-3">{{ ucfirst($booking->status) }}</span>
                        <i class="bi bi-info-circle text-white-50"></i>
                    </div>
                    <h6 class="text-white-50 small fw-bold text-uppercase mb-1">Event Date</h6>
                    <h4 class="fw-bold mb-0">{{ \Carbon\Carbon::parse($booking->event_date)->format('F d, Y') }}</h4>
                </div>

                <div class="card-body p-4 bg-white">
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="p-3 bg-light rounded-4 border-start border-4" style="border-color: #FF7A00 !important;">
                                <label class="extra-small text-muted fw-bold text-uppercase d-block">Pax</label>
                                <span class="fw-bold h5 mb-0 text-dark">{{ $booking->pax }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded-4 border-start border-4 border-dark">
                                <label class="extra-small text-muted fw-bold text-uppercase d-block">Total</label>
                                <span class="fw-bold h5 mb-0 text-dark">₱{{ number_format($booking->pax * ($booking->catererProfile->price_per_guest ?? 0), 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 d-flex align-items-center">
                        <i class="bi bi-people-fill me-2 text-warning"></i> Participants
                    </h6>
                    <div class="participant-list gap-3 d-flex flex-column">
                        <div class="d-flex align-items-center p-2 rounded-3 hover-light">
                            <div class="avatar-sm bg-dark text-white rounded-circle me-3">
                                {{ strtoupper(substr($booking->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="mb-0 fw-bold small">Customer</p>
                                <p class="mb-0 text-muted extra-small">{{ $booking->user->name }}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center p-2 rounded-3 hover-light">
                            <div class="avatar-sm text-white rounded-circle me-3" style="background-color: #FF7A00;">
                                {{ strtoupper(substr($booking->catererProfile->business_name ?? 'C', 0, 1)) }}
                            </div>
                            <div>
                                <p class="mb-0 fw-bold small">Caterer</p>
                                <p class="mb-0 text-muted extra-small">{{ $booking->catererProfile->business_name ?? 'Business' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Creative Chat Interface --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden d-flex flex-column" style="height: 75vh; background: #fff;">
                <div class="card-header bg-white border-bottom p-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="position-relative me-3">
                            <div class="rounded-circle bg-success" style="width: 10px; height: 10px; position: absolute; bottom: 2px; right: 2px; border: 2px solid white; z-index: 1;"></div>
                            <i class="bi bi-chat-dots-fill fs-4 text-dark"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Live Discussion</h5>
                    </div>
                    <small class="text-muted"><i class="bi bi-shield-check me-1"></i> Secure Collaboration</small>
                </div>

                {{-- Chat History --}}
                <div class="card-body p-4 overflow-auto custom-chat-bg" id="chat-window">
                    <div class="d-flex flex-column gap-3">
                        @forelse($booking->messages as $msg)
                            <div class="d-flex {{ $msg->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
                                <div class="message-wrapper">
                                    <div class="message-bubble {{ $msg->sender_id === auth()->id() ? 'sent' : 'received' }}">
                                        <p class="mb-0">{{ $msg->message }}</p>
                                    </div>
                                    <small class="text-muted mt-1 d-block {{ $msg->sender_id === auth()->id() ? 'text-end' : 'text-start' }}" style="font-size: 0.65rem;">
                                        {{ $msg->created_at->format('h:i A') }}
                                    </small>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="bi bi-chat-square-text" style="font-size: 3rem; color: #FF7A00; opacity: 0.3;"></i>
                                </div>
                                <h6 class="fw-bold text-muted">No messages yet</h6>
                                <p class="small text-muted px-5">Start the conversation by asking about the menu, venue, or specific dietary requirements.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Message Input --}}
                <div class="card-footer bg-white border-0 p-4">
                    <form action="{{ route('chat.store', $booking->id) }}" method="POST">
                        @csrf
                        <div class="input-group bg-light rounded-pill p-1 shadow-sm border">
                            <input type="text" name="message" class="form-control border-0 bg-transparent px-4 py-3" placeholder="Write a message..." required autocomplete="off">
                            <button type="submit" class="btn rounded-pill px-4 ms-1 transition-all" style="background-color: #FF7A00; color: white;">
                                <i class="bi bi-send-fill"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal remains the same but with consistent styling --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('bookings.update', $booking->id) }}" method="POST" class="modal-content border-0 rounded-4 shadow-lg">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="rejected">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold mb-0">Reject Inquiry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small">Choosing to reject will notify the customer. Please select a reason:</p>
                <select name="rejection_reason" class="form-select bg-light border-0 p-3 rounded-3 mb-3" required>
                    <option value="Fully booked for this date">Fully booked for this date</option>
                    <option value="Event size not supported">Event size not supported</option>
                    <option value="Outside service area">Outside service area</option>
                    <option value="Other">Other</option>
                </select>
                <textarea name="custom_reason" class="form-control bg-light border-0 p-3 rounded-3" rows="3" placeholder="Write a professional note to the client..."></textarea>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-danger rounded-pill px-4 w-100 py-2 fw-bold">Confirm Rejection</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Avatars & Text */
    .avatar-sm { width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9rem; }
    .extra-small { font-size: 0.7rem; letter-spacing: 0.3px; }
    .hover-light:hover { background-color: #f8f9fa; transition: 0.2s; }

    /* Custom Chat Styling */
    .custom-chat-bg {
        background-color: #ffffff;
        background-image: radial-gradient(#FF7A00 0.5px, transparent 0.5px);
        background-size: 20px 20px;
        background-opacity: 0.05;
    }

    .message-wrapper { max-width: 80%; }
    
    .message-bubble {
        padding: 12px 18px;
        font-size: 0.95rem;
        line-height: 1.5;
        position: relative;
    }

    .message-bubble.sent {
        background: #FF7A00;
        color: white;
        border-radius: 20px 20px 4px 20px;
        box-shadow: 0 4px 15px rgba(255, 122, 0, 0.2);
    }

    .message-bubble.received {
        background: #f1f3f5;
        color: #212529;
        border-radius: 20px 20px 20px 4px;
        border: 1px solid #e9ecef;
    }

    /* Animation */
    .transition-all { transition: all 0.3s ease; }
    .btn:hover { transform: translateY(-1px); filter: brightness(1.1); }

    /* Scrollbar */
    #chat-window::-webkit-scrollbar { width: 5px; }
    #chat-window::-webkit-scrollbar-track { background: transparent; }
    #chat-window::-webkit-scrollbar-thumb { background: #e9ecef; border-radius: 10px; }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const chatWindow = document.getElementById('chat-window');
        chatWindow.scrollTop = chatWindow.scrollHeight;
    });
</script>
@endsection