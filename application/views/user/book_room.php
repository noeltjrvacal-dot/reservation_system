<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Room - Belle's Hotel Reservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h1 { font-size: 22px; }
        .btn-back { background: rgba(255,255,255,0.2); color: white; padding: 8px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .container { max-width: 900px; margin: 40px auto; padding: 0 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .room-preview { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .room-preview img { width: 100%; height: 220px; object-fit: cover; }
        .room-preview-details { padding: 20px; }
        .room-preview-details h2 { color: #333; margin-bottom: 15px; }
        .detail-row { display: flex; align-items: center; gap: 10px; color: #666; font-size: 14px; margin-bottom: 10px; }
        .detail-row i { color: #667eea; width: 18px; }
        .price-badge { background: #667eea; color: white; padding: 8px 15px; border-radius: 5px; font-weight: 600; display: inline-block; margin-top: 10px; }
        .booking-form { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .booking-form h2 { color: #333; margin-bottom: 25px; font-size: 22px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; color: #555; font-weight: 500; margin-bottom: 8px; font-size: 14px; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #667eea; }
        .total-price { background: #f0f4ff; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 16px; color: #333; }
        .total-price span { font-weight: 700; color: #667eea; font-size: 20px; }
        .btn-submit { width: 100%; padding: 14px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; }
        .btn-submit:hover { opacity: 0.9; }
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: #fee; color: #c33; border: 1px solid #fcc; }
        @media (max-width: 768px) {
            .navbar { padding: 12px 15px; }
            .navbar h1 { font-size: 15px; }
            .container { grid-template-columns: 1fr; margin: 15px auto; padding: 0 12px; gap: 15px; }
            .room-preview img { height: 180px; }
            .booking-form { padding: 20px; }
            .btn-back { padding: 7px 12px; font-size: 12px; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Belle's Hotel Reservation</h1>
        <a href="<?php echo site_url('user/dashboard'); ?>" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="container">
        <div class="room-preview">
            <img src="<?php echo $room->image_url; ?>" alt="Room <?php echo $room->room_number; ?>">
            <div class="room-preview-details">
                <h2>Room <?php echo $room->room_number; ?></h2>
                <div class="detail-row"><i class="fas fa-bed"></i> <?php echo $room->room_type; ?></div>
                <div class="detail-row"><i class="fas fa-users"></i> Sleeps <?php echo $room->capacity; ?> people</div>
                <div class="detail-row"><i class="fas fa-wifi"></i> <?php echo $room->features; ?></div>
                <div class="price-badge">₱<?php echo number_format($room->price, 2); ?> / night</div>
            </div>
        </div>

        <div class="booking-form">
            <h2><i class="fas fa-calendar-check"></i> Book This Room</h2>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-error"><?php echo $this->session->flashdata('error'); ?></div>
            <?php endif; ?>

            <form action="<?php echo site_url('user/submit_booking'); ?>" method="post" id="bookingForm">
                <input type="hidden" name="room_id" value="<?php echo $room->id; ?>">
                <input type="hidden" name="price_per_night" value="<?php echo $room->price; ?>">

                <div class="form-group">
                    <label><i class="fas fa-sign-in-alt"></i> Check-in Date</label>
                    <input type="date" name="check_in_date" id="check_in" min="<?php echo date('Y-m-d'); ?>" required onchange="calculateTotal()">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-sign-out-alt"></i> Check-out Date</label>
                    <input type="date" name="check_out_date" id="check_out" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required onchange="calculateTotal()">
                </div>

                <div class="total-price" id="totalDiv" style="display:none;">
                    Total: <span id="totalAmount">₱0.00</span>
                    <small id="nightsText" style="display:block; color:#666; margin-top:5px;"></small>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-credit-card"></i> Payment Method</label>
                    <select name="payment_method" required style="width:100%; padding:12px; border:1px solid #e0e0e0; border-radius:8px; font-size:14px;">
                        <option value="">Select Payment Method</option>
                        <option value="Cash">Cash</option>
                        <option value="GCash">GCash</option>
                        <option value="Credit Card">Credit Card</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-sticky-note"></i> Special Requests (Optional)</label>
                    <textarea name="notes" rows="3" placeholder="Any special requests..."></textarea>
                </div>

                <button type="submit" class="btn-submit"><i class="fas fa-check-circle"></i> Submit Booking</button>
            </form>
        </div>
    </div>

    <script>
        function calculateTotal() {
            var checkIn = document.getElementById('check_in').value;
            var checkOut = document.getElementById('check_out').value;
            var pricePerNight = <?php echo $room->price; ?>;

            if (checkIn && checkOut) {
                var nights = (new Date(checkOut) - new Date(checkIn)) / (1000 * 60 * 60 * 24);
                if (nights > 0) {
                    var total = nights * pricePerNight;
                    document.getElementById('totalAmount').textContent = '₱' + total.toLocaleString('en-PH', {minimumFractionDigits: 2});
                    document.getElementById('nightsText').textContent = nights + ' night(s) x ₱' + pricePerNight.toLocaleString();
                    document.getElementById('totalDiv').style.display = 'block';
                }
            }
        }
    </script>
</body>
</html>
