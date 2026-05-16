<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check In - Belle's Hotel Reservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: linear-gradient(180deg, #2ecc71 0%, #27ae60 100%); color: white; padding: 20px 0; position: fixed; height: 100vh; overflow-y: auto; }
        .sidebar-header { padding: 0 20px 20px; border-bottom: 1px solid rgba(255,255,255,0.2); margin-bottom: 20px; }
        .sidebar-header h2 { font-size: 18px; font-weight: 600; }
        .menu-item { padding: 12px 20px; color: white; text-decoration: none; display: flex; align-items: center; gap: 12px; transition: all 0.3s; }
        .menu-item:hover { background: rgba(255,255,255,0.1); }
        .menu-item.active { background: rgba(255,255,255,0.2); border-left: 4px solid white; }
        .menu-item i { width: 20px; text-align: center; }
        .main-content { flex: 1; margin-left: 250px; padding: 20px; }
        .top-bar { background: white; padding: 15px 25px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .top-bar h1 { font-size: 22px; color: #333; }
        .btn-logout { padding: 8px 20px; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .content-section { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0; }
        .section-header h2 { font-size: 20px; color: #333; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background: #2ecc71; color: white; padding: 12px 14px; text-align: left; }
        td { padding: 12px 14px; border-bottom: 1px solid #f0f0f0; color: #555; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; white-space: nowrap; display: inline-block; }
        .status-pending    { background: #fff3cd; color: #856404; }
        .status-confirmed  { background: #d4edda; color: #155724; }
        .status-rejected   { background: #f8d7da; color: #721c24; }
        .status-checked_out{ background: #d1ecf1; color: #0c5460; }
        .payment-paid   { background: #d4edda; color: #155724; }
        .payment-unpaid { background: #fff3cd; color: #856404; }
        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .btn-action { padding: 5px 12px; border: none; border-radius: 5px; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; white-space: nowrap; display: inline-block; }
        .btn-confirm  { background: #2ecc71; color: white; }
        .btn-reject   { background: #e74c3c; color: white; }
        .btn-checkout { background: #3498db; color: white; }
        .btn-payment  { background: #f39c12; color: white; }
        .btn-action:hover { opacity: 0.85; }
        .alert { padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error   { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .empty-state { text-align: center; padding: 50px; color: #999; }
        .filter-tabs { display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; }
        .filter-tab { padding: 7px 18px; border-radius: 20px; font-size: 13px; font-weight: 600; border: 2px solid #2ecc71; cursor: pointer; background: white; color: #2ecc71; }
        .filter-tab.active { background: #2ecc71; color: white; }
    </style>
</head>
<body>
<div class="container">
    <div class="sidebar">
        <div class="sidebar-header"><h2><i class="fas fa-hotel"></i> Belle's Hotel</h2></div>
        <a href="<?php echo site_url('dashboard'); ?>" class="menu-item"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
        <a href="<?php echo site_url('dashboard/room_types'); ?>" class="menu-item"><i class="fas fa-bed"></i><span>Room Type</span></a>
        <a href="<?php echo site_url('dashboard'); ?>" class="menu-item"><i class="fas fa-door-open"></i><span>Rooms</span></a>
        <a href="<?php echo site_url('dashboard/checkin'); ?>" class="menu-item active"><i class="fas fa-calendar-check"></i><span>Check In</span></a>
        <a href="<?php echo site_url('dashboard/guests'); ?>" class="menu-item"><i class="fas fa-users"></i><span>Guests</span></a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1><i class="fas fa-calendar-check"></i> Bookings &amp; Check-In</h1>
            <div style="display:flex;align-items:center;gap:15px;">
                <span><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($user['full_name']); ?></span>
                <a href="<?php echo site_url('auth/logout'); ?>" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?></div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?></div>
        <?php endif; ?>

        <div class="content-section">
            <div class="section-header">
                <h2>All Bookings</h2>
                <span style="font-size:13px;color:#888;"><?php echo count($bookings); ?> total</span>
            </div>

            <div class="filter-tabs">
                <button class="filter-tab active" id="tab-all"          onclick="filterTable('all',this)">All (<?php echo count($bookings); ?>)</button>
                <button class="filter-tab" id="tab-pending"    onclick="filterTable('pending',this)">Pending</button>
                <button class="filter-tab" id="tab-confirmed"  onclick="filterTable('confirmed',this)">Confirmed</button>
                <button class="filter-tab" id="tab-checked_out" onclick="filterTable('checked_out',this)">Checked Out</button>
                <button class="filter-tab" id="tab-rejected"   onclick="filterTable('rejected',this)">Rejected</button>
            </div>

            <?php if(!empty($bookings)): ?>
            <div style="overflow-x:auto;">
                <table id="bookingsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Guest</th>
                            <th>Room</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($bookings as $b): ?>
                        <tr data-status="<?php echo $b->status; ?>">
                            <td><?php echo $b->id; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($b->full_name); ?></strong><br>
                                <small style="color:#999;"><?php echo htmlspecialchars($b->email); ?></small>
                            </td>
                            <td>Room <?php echo $b->room_number; ?><br><small><?php echo $b->room_type; ?></small></td>
                            <td><?php echo date('M d, Y', strtotime($b->check_in_date)); ?></td>
                            <td><?php echo date('M d, Y', strtotime($b->check_out_date)); ?></td>
                            <td>&#8369;<?php echo number_format($b->total_price, 2); ?></td>
                            <td>
                                <small><?php echo htmlspecialchars(!empty($b->payment_method) ? $b->payment_method : 'N/A'); ?></small><br>
                                <?php if(!empty($b->payment_status) && $b->payment_status === 'paid'): ?>
                                    <span class="status-badge payment-paid">Paid</span>
                                <?php else: ?>
                                    <span class="status-badge payment-unpaid">Unpaid</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                    $labels = ['pending'=>'Pending','confirmed'=>'Confirmed','rejected'=>'Rejected','checked_out'=>'Checked Out'];
                                    $label  = isset($labels[$b->status]) ? $labels[$b->status] : ucfirst($b->status);
                                ?>
                                <span class="status-badge status-<?php echo $b->status; ?>"><?php echo $label; ?></span>
                            </td>
                            <td>
                                <div class="actions">
                                    <?php if($b->status === 'pending'): ?>
                                        <a href="<?php echo site_url('dashboard/confirm_booking/'.$b->id); ?>" class="btn-action btn-confirm"><i class="fas fa-check"></i> Confirm</a>
                                        <a href="<?php echo site_url('dashboard/reject_booking/'.$b->id); ?>" class="btn-action btn-reject"><i class="fas fa-times"></i> Reject</a>
                                    <?php elseif($b->status === 'confirmed'): ?>
                                        <a href="<?php echo site_url('dashboard/checkout_booking/'.$b->id); ?>" class="btn-action btn-checkout"><i class="fas fa-sign-out-alt"></i> Check Out</a>
                                        <?php if(empty($b->payment_status) || $b->payment_status !== 'paid'): ?>
                                            <a href="<?php echo site_url('dashboard/confirm_payment/'.$b->id); ?>" class="btn-action btn-payment"><i class="fas fa-credit-card"></i> Mark Paid</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="color:#ccc;font-size:12px;">&#8212;</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times" style="font-size:48px;margin-bottom:15px;display:block;"></i>
                    <p>No bookings found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function filterTable(status, btn) {
        document.querySelectorAll('.filter-tab').forEach(function(t){ t.classList.remove('active'); });
        btn.classList.add('active');
        document.querySelectorAll('#bookingsTable tbody tr').forEach(function(row){
            row.style.display = (status === 'all' || row.dataset.status === status) ? '' : 'none';
        });
    }

    // Auto-apply filter from URL hash (e.g. #pending)
    window.addEventListener('load', function() {
        var hash = window.location.hash.replace('#', '');
        var validFilters = ['all', 'pending', 'confirmed', 'checked_out', 'rejected'];
        if (hash && validFilters.indexOf(hash) !== -1) {
            var tab = document.getElementById('tab-' + hash);
            if (tab) filterTable(hash, tab);
        }
    });
</script>
</body>
</html>
