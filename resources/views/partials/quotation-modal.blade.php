<style>
    .modal-overlay {
        display: none; 
        position: fixed;
        z-index: 1000;
        left: 0; top: 0;
        width: 100%; height: 100%;
        background-color: rgba(0,0,0,0.5);
        align-items: center;
        justify-content: center;
    }
    .modal-content {
        background-color: #fff;
        padding: 25px;
        border-radius: 8px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .modal-header { border-bottom: 1px solid #eee; margin-bottom: 15px; padding-bottom: 10px; display: flex; justify-content: space-between; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-weight: bold; margin-bottom: 5px; color: #333; }
    .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
    .modal-footer { text-align: right; margin-top: 20px; }
    .btn-send { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
    .btn-close { background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
</style>

<div id="quotationModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Step 1: Send Quotation</h3>
            <button type="button" onclick="closeQuoteModal()" style="background:none; border:none; font-size:20px;">&times;</button>
        </div>

        <form id="quoteForm" action="{{ route('bookings.update-quote') }}" method="POST">
            @csrf
            <input type="hidden" id="booking_id" name="booking_id">

            <div class="form-group">
                <label>Base Price (PHP)</label>
                <input type="number" name="base_price" placeholder="Enter food/service cost" required min="1">
            </div>

            <div class="form-group">
                <label>Additional Fees (Staff/Transport)</label>
                <input type="number" name="additional_fees" value="0" min="0">
            </div>

            <div class="form-group">
                <label>Notes to Client</label>
                <textarea name="notes" rows="3" placeholder="Breakdown of costs or special terms..."></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-close" onclick="closeQuoteModal()">Cancel</button>
                <button type="submit" class="btn-send">Send Quote to Client</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openQuoteModal(id) {
        document.getElementById('booking_id').value = id;
        document.getElementById('quotationModal').style.display = 'flex';
    }

    function closeQuoteModal() {
        document.getElementById('quotationModal').style.display = 'none';
    }

    // Close modal if clicking outside the box
    window.onclick = function(event) {
        let modal = document.getElementById('quotationModal');
        if (event.target == modal) {
            closeQuoteModal();
        }
    }
</script>