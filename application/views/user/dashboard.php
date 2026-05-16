<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Belle's Hotel Reservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; }
        .navbar h1 { font-size: 22px; }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .btn-logout { background: rgba(255,255,255,0.2); color: white; padding: 8px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .tabs { display: flex; gap: 10px; margin-bottom: 25px; }
        .tab { padding: 10px 25px; border-radius: 25px; cursor: pointer; font-weight: 600; font-size: 14px; border: 2px solid #667eea; text-decoration: none; }
        .tab.active { background: #667eea; color: white; }
        .tab:not(.active) { color: #667eea; background: white; }
        .section-title { font-size: 22px; color: #333; margin-bottom: 20px; font-weight: 600; }
        .rooms-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
        .room-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.08); transition: all 0.3s; }
        .room-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        .room-image { width: 100%; height: 180px; object-fit: cover; }
        .room-details { padding: 15px; }
        .room-title { font-size: 16px; font-weight: 600; color: #333; margin-bottom: 8px; }
        .room-info { display: flex; align-items: center; gap: 5px; color: #666; font-size: 13px; margin-bottom: 5px; }
        .room-info i { color: #667eea; width: 16px; }
        .room-price { display: inline-block; background: #667eea; color: white; padding: 5px 12px; border-radius: 5px; font-weight: 600; font-size: 14px; margin: 8px 0; }
        .btn-book { width: 100%; padding: 10px; background: #2ecc71; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; margin-top: 8px; text-decoration: none; display: block; text-align: center; font-size: 14px; }
        .btn-book:hover { background: #27ae60; }
        .bookings-table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .bookings-table th { background: #667eea; color: white; padding: 14px 15px; text-align: left; font-size: 14px; }
        .bookings-table td { padding: 14px 15px; border-bottom: 1px solid #f0f0f0; font-size: 14px; color: #555; }
        .bookings-table tr:last-child td { border-bottom: none; }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        .status-checked_out { background: #d1ecf1; color: #0c5460; }
        .payment-unpaid { background: #fff3cd; color: #856404; }
        .payment-paid { background: #d4edda; color: #155724; }
        .btn-pay { padding: 5px 14px; background: #e67e22; color: white; border-radius: 5px; font-size: 12px; font-weight: 600; text-decoration: none; white-space: nowrap; }
        .btn-pay:hover { background: #d35400; }
        .stars { color: #f39c12; font-size: 13px; }
        .stars-empty { color: #ddd; font-size: 13px; }
        .rating-count { font-size: 11px; color: #999; margin-left: 4px; }
        .review-form { background: #f9f9f9; border-radius: 8px; padding: 12px; margin-top: 8px; border: 1px solid #eee; }
        .review-form textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; resize: none; }
        .star-select { display: flex; gap: 4px; margin-bottom: 8px; flex-direction: row-reverse; justify-content: flex-end; }
        .star-select input { display: none; }
        .star-select label { font-size: 22px; color: #ddd; cursor: pointer; }
        .star-select input:checked ~ label,
        .star-select label:hover,
        .star-select label:hover ~ label { color: #f39c12; }
        .btn-review { padding: 6px 16px; background: #667eea; color: white; border: none; border-radius: 5px; font-size: 12px; font-weight: 600; cursor: pointer; margin-top: 8px; }
        .reviewed-badge { padding: 4px 10px; background: #e8f5e9; color: #2e7d32; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .alert { padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .empty-state { text-align: center; padding: 50px; color: #999; background: white; border-radius: 10px; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .navbar { padding: 12px 15px; }
            .navbar h1 { font-size: 15px; }
            .user-info span { display: none; }
            .btn-logout { padding: 7px 12px; font-size: 12px; }
            .container { padding: 0 12px; margin: 15px auto; }
            .tabs { gap: 6px; }
            .tab { padding: 8px 12px; font-size: 12px; }
            .section-title { font-size: 18px; }
            .rooms-grid { grid-template-columns: 1fr; }

            /* Bookings: card layout instead of table */
            .bookings-table thead { display: none; }
            .bookings-table, .bookings-table tbody, .bookings-table tr, .bookings-table td { display: block; width: 100%; }
            .bookings-table tr { background: white; border-radius: 10px; margin-bottom: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); padding: 12px; }
            .bookings-table td { padding: 5px 0; border: none; font-size: 13px; display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; }
            .bookings-table td::before { content: attr(data-label); font-weight: 600; color: #888; font-size: 11px; text-transform: uppercase; flex-shrink: 0; min-width: 80px; }
            .review-form { width: 100%; }
        }
        @media (max-width: 400px) {
            .tab { padding: 7px 10px; font-size: 11px; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1><i class="fas fa-hotel"></i> Belle's Hotel Reservation</h1>
        <div class="user-info">
            <span><i class="fas fa-user-circle"></i> <?php echo $user['full_name']; ?></span>
            <a href="<?php echo site_url('auth/logout'); ?>" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?></div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?></div>
        <?php endif; ?>

        <div class="tabs">
            <a href="#rooms" class="tab active" onclick="showTab('rooms', this)"><i class="fas fa-door-open"></i> Available Rooms</a>
            <a href="#bookings" class="tab" onclick="showTab('bookings', this)"><i class="fas fa-calendar-alt"></i> My Bookings (<?php echo count($my_bookings); ?>)</a>
        </div>

        <!-- Available Rooms -->
        <div id="rooms">
            <div class="section-title">Available Rooms</div>
            <div class="rooms-grid">
                <?php if(!empty($rooms)): ?>
                    <?php foreach($rooms as $room): ?>
                        <div class="room-card">
                            <img src="<?php echo $room->image_url; ?>" alt="Room <?php echo $room->room_number; ?>" class="room-image">
                            <div class="room-details">
                                <div class="room-title">Room <?php echo $room->room_number; ?></div>
                                <div class="room-info"><i class="fas fa-bed"></i> <?php echo $room->room_type; ?></div>
                                <div class="room-info"><i class="fas fa-users"></i> Sleeps <?php echo $room->capacity; ?></div>
                                <div class="room-price">₱<?php echo number_format($room->price, 2); ?> / night</div>
                                <div class="room-info"><i class="fas fa-check"></i> <?php echo $room->features; ?></div>
                                <?php
                                    $avg = isset($ratings[$room->id]) ? $ratings[$room->id]->avg_rating : 0;
                                    $total_rev = isset($ratings[$room->id]) ? $ratings[$room->id]->total_reviews : 0;
                                    $full = floor($avg); $half = ($avg - $full) >= 0.5 ? 1 : 0;
                                ?>
                                <div style="margin:6px 0;">
                                    <?php for($s=1;$s<=5;$s++): ?>
                                        <?php if($s<=$full): ?>
                                            <i class="fas fa-star" style="color:#f39c12;font-size:13px;"></i>
                                        <?php elseif($half && $s==$full+1): ?>
                                            <i class="fas fa-star-half-alt" style="color:#f39c12;font-size:13px;"></i>
                                        <?php else: ?>
                                            <i class="far fa-star" style="color:#ddd;font-size:13px;"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    <span class="rating-count"><?php echo $total_rev > 0 ? number_format($avg,1).' ('.$total_rev.' review'.($total_rev!=1?'s':'').')' : 'No reviews yet'; ?></span>
                                </div>
                                <a href="<?php echo site_url('user/book_room/'.$room->id); ?>" class="btn-book"><i class="fas fa-calendar-check"></i> Book Now</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state" style="grid-column:1/-1">
                        <i class="fas fa-bed" style="font-size:48px; margin-bottom:15px;"></i>
                        <p>No rooms available at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- My Bookings -->
        <div id="bookings" style="display:none;">
            <div class="section-title">My Bookings</div>
            <?php if(!empty($my_bookings)): ?>
                <table class="bookings-table">
                    <thead>
                        <tr>
                            <th>Room</th>
                            <th>Type</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Review</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($my_bookings as $b): ?>
                            <tr>
                                <td data-label="Room">Room <?php echo $b->room_number; ?></td>
                                <td data-label="Type"><?php echo $b->room_type; ?></td>
                                <td data-label="Check-in"><?php echo date('M d, Y', strtotime($b->check_in_date)); ?></td>
                                <td data-label="Check-out"><?php echo date('M d, Y', strtotime($b->check_out_date)); ?></td>
                                <td data-label="Total">₱<?php echo number_format($b->total_price, 2); ?></td>
                                <td data-label="Status">
                                    <span class="status-badge status-<?php echo $b->status; ?>">
                                        <?php
                                            $labels = ['pending'=>'⏳ Pending','confirmed'=>'✅ Confirmed','rejected'=>'❌ Rejected','checked_out'=>'🏁 Checked Out'];
                                            echo $labels[$b->status] ?? ucfirst($b->status);
                                        ?>
                                    </span>
                                </td>
                                <td data-label="Payment">
                                    <?php if(isset($b->payment_status) && $b->payment_status === 'paid'): ?>
                                        <span class="status-badge payment-paid">💳 Paid</span>
                                    <?php elseif($b->status === 'confirmed'): ?>
                                        <a href="<?php echo site_url('user/pay_booking/'.$b->id); ?>" class="btn-pay"><i class="fas fa-credit-card"></i> Pay Now</a>
                                    <?php else: ?>
                                        <span class="status-badge payment-unpaid">⏳ Unpaid</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Review">
                                    <?php if($b->status === 'checked_out'): ?>
                                        <?php if(in_array($b->id, $reviewed_bookings)): ?>
                                            <span class="reviewed-badge"><i class="fas fa-check"></i> Reviewed</span>
                                        <?php else: ?>
                                            <div class="review-form">
                                                <form action="<?php echo site_url('user/submit_review'); ?>" method="post">
                                                    <input type="hidden" name="booking_id" value="<?php echo $b->id; ?>">
                                                    <input type="hidden" name="room_id" value="<?php echo $b->room_id; ?>">
                                                    <div class="star-select">
                                                        <input type="radio" name="rating" id="s5_<?php echo $b->id; ?>" value="5"><label for="s5_<?php echo $b->id; ?>">&#9733;</label>
                                                        <input type="radio" name="rating" id="s4_<?php echo $b->id; ?>" value="4"><label for="s4_<?php echo $b->id; ?>">&#9733;</label>
                                                        <input type="radio" name="rating" id="s3_<?php echo $b->id; ?>" value="3" checked><label for="s3_<?php echo $b->id; ?>">&#9733;</label>
                                                        <input type="radio" name="rating" id="s2_<?php echo $b->id; ?>" value="2"><label for="s2_<?php echo $b->id; ?>">&#9733;</label>
                                                        <input type="radio" name="rating" id="s1_<?php echo $b->id; ?>" value="1"><label for="s1_<?php echo $b->id; ?>">&#9733;</label>
                                                    </div>
                                                    <textarea name="comment" rows="2" placeholder="Share your experience..." required></textarea>
                                                    <button type="submit" class="btn-review"><i class="fas fa-paper-plane"></i> Submit</button>
                                                </form>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="color:#ccc;font-size:12px;">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times" style="font-size:48px; margin-bottom:15px;"></i>
                    <p>You have no bookings yet. Browse available rooms and book one!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showTab(tab, el) {
            event.preventDefault();
            document.getElementById('rooms').style.display = 'none';
            document.getElementById('bookings').style.display = 'none';
            document.getElementById(tab).style.display = 'block';
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            el.classList.add('active');
        }
    </script>
</body>
</html>
