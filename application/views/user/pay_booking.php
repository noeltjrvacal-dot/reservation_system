<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Booking - Belle's Hotel Reservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h1 { font-size: 22px; }
        .btn-back { background: rgba(255,255,255,0.2); color: white; padding: 8px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .container { max-width: 600px; margin: 40px auto; padding: 0 20px; }
        .card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .card h2 { color: #333; margin-bottom: 25px; font-size: 22px; }
        .summary { background: #f0f4ff; border-radius: 8px; padding: 20px; margin-bottom: 25px; }
        .summary-row { display: flex; justify-content: space-between; font-size: 14px; color: #555; margin-bottom: 8px; }
        .summary-row:last-child { margin-bottom: 0; font-weight: 700; font-size: 16px; color: #333; border-top: 1px solid #dde; padding-top: 10px; margin-top: 5px; }
        .summary-row span:last-child { color: #667eea; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; color: #555; font-weight: 500; margin-bottom: 8px; font-size: 14px; }
        .form-group select, .form-group input { width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; }
        .form-group select:focus, .form-group input:focus { outline: none; border-color: #667eea; }
        .reference-group { display: none; }
        .btn-submit { width: 100%; padding: 14px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; }
        .btn-submit:hover { opacity: 0.9; }
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: #fee; color: #c33; border: 1px solid #fcc; }
        .payment-icons { display: flex; gap: 10px; margin-top: 8px; flex-wrap: wrap; }
        .payment-icon { padding: 8px 14px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 13px; color: #555; cursor: pointer; transition: all 0.2s; }
        .payment-icon.selected { border-color: #667eea; background: #f0f4ff; color: #667eea; font-weight: 600; }
        @media (max-width: 768px) {
            .navbar { padding: 12px 15px; }
            .navbar h1 { font-size: 15px; }
            .container { margin: 15px auto; padding: 0 12px; }
            .card { padding: 20px; }
            .btn-back { padding: 7px 12px; font-size: 12px; }
            .summary-row { font-size: 13px; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1><i class="fas fa-hotel"></i> Belle's Hotel Reservation</h1>
        <a href="<?php echo site_url('user/dashboard'); ?>" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="container">
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?></div>
        <?php endif; ?>

        <div class="card">
            <h2><i class="fas fa-credit-card"></i> Complete Payment</h2>

            <div class="summary">
                <div class="summary-row"><span>Room</span><span>Room <?php echo $booking->room_number; ?> (<?php echo $booking->room_type; ?>)</span></div>
                <div class="summary-row"><span>Check-in</span><span><?php echo date('M d, Y', strtotime($booking->check_in_date)); ?></span></div>
                <div class="summary-row"><span>Check-out</span><span><?php echo date('M d, Y', strtotime($booking->check_out_date)); ?></span></div>
                <div class="summary-row"><span>Total Amount</span><span>₱<?php echo number_format($booking->total_price, 2); ?></span></div>
            </div>

            <form action="<?php echo site_url('user/submit_payment'); ?>" method="post" id="paymentForm">
                <input type="hidden" name="booking_id" value="<?php echo $booking->id; ?>">

                <div class="form-group">
                    <label><i class="fas fa-wallet"></i> Payment Method</label>
                    <select name="payment_method" id="payment_method" required onchange="toggleReference(this.value)">
                        <option value="">Select Payment Method</option>
                        <option value="Cash" <?php echo ($booking->payment_method === 'Cash') ? 'selected' : ''; ?>>💵 Cash</option>
                        <option value="GCash" <?php echo ($booking->payment_method === 'GCash') ? 'selected' : ''; ?>>📱 GCash</option>
                        <option value="Credit Card" <?php echo ($booking->payment_method === 'Credit Card') ? 'selected' : ''; ?>>💳 Credit Card</option>
                        <option value="Bank Transfer" <?php echo ($booking->payment_method === 'Bank Transfer') ? 'selected' : ''; ?>>🏦 Bank Transfer</option>
                    </select>
                </div>

                <div class="form-group reference-group" id="referenceGroup">
                    <label><i class="fas fa-hashtag"></i> Reference / Transaction Number</label>
                    <input type="text" name="reference_number" id="reference_number" placeholder="e.g. GCash ref: 1234567890">
                </div>

                <button type="submit" class="btn-submit"><i class="fas fa-check-circle"></i> Confirm Payment</button>
            </form>
        </div>
    </div>

    <script>
        function toggleReference(method) {
            var group = document.getElementById('referenceGroup');
            var ref   = document.getElementById('reference_number');
            if (method === 'GCash' || method === 'Credit Card' || method === 'Bank Transfer') {
                group.style.display = 'block';
                ref.required = true;
            } else {
                group.style.display = 'none';
                ref.required = false;
            }
        }
        // Trigger on load if pre-selected
        toggleReference(document.getElementById('payment_method').value);
    </script>
</body>
</html>
