<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guests - Belle's Hotel Reservation</title>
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
        .btn-logout { padding: 8px 20px; background: #e74c3c; color: white; border: none; border-radius: 5px; text-decoration: none; font-size: 14px; }
        .content-section { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0; }
        .section-header h2 { font-size: 20px; color: #333; }
        .search-box { padding: 8px 14px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; width: 220px; }
        .search-box:focus { outline: none; border-color: #2ecc71; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background: #2ecc71; color: white; padding: 12px 14px; text-align: left; white-space: nowrap; }
        td { padding: 12px 14px; border-bottom: 1px solid #f0f0f0; color: #555; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f9fffe; }
        .avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, #2ecc71, #27ae60); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 15px; flex-shrink: 0; }
        .user-cell { display: flex; align-items: center; gap: 12px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-blue   { background: #dbeafe; color: #1d4ed8; }
        .badge-orange { background: #fff3cd; color: #856404; }
        .badge-green  { background: #d4edda; color: #155724; }
        .badge-teal   { background: #d1ecf1; color: #0c5460; }
        .btn-view { padding: 5px 14px; background: #3498db; color: white; border-radius: 5px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-view:hover { background: #2980b9; }
        .empty-state { text-align: center; padding: 60px; color: #999; }
        .empty-state i { font-size: 52px; margin-bottom: 15px; display: block; }
    </style>
</head>
<body>
<div class="container">
    <div class="sidebar">
        <div class="sidebar-header"><h2><i class="fas fa-hotel"></i> Belle's Hotel</h2></div>
        <a href="<?php echo site_url('dashboard'); ?>" class="menu-item"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
        <a href="<?php echo site_url('dashboard/room_types'); ?>" class="menu-item"><i class="fas fa-bed"></i><span>Room Type</span></a>
        <a href="<?php echo site_url('dashboard'); ?>" class="menu-item"><i class="fas fa-door-open"></i><span>Rooms</span></a>
        <a href="<?php echo site_url('dashboard/checkin'); ?>" class="menu-item"><i class="fas fa-calendar-check"></i><span>Check In</span></a>
        <a href="<?php echo site_url('dashboard/guests'); ?>" class="menu-item active"><i class="fas fa-users"></i><span>Guests</span></a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1><i class="fas fa-users"></i> Guests</h1>
            <div style="display:flex;align-items:center;gap:15px;">
                <span><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($user['full_name']); ?></span>
                <a href="<?php echo site_url('auth/logout'); ?>" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="content-section">
            <div class="section-header">
                <h2>Users Who Booked <span style="font-size:14px;color:#888;font-weight:400;"><?php echo count($guests); ?> guest<?php echo count($guests) != 1 ? 's' : ''; ?></span></h2>
                <input type="text" class="search-box" id="searchInput" placeholder="Search name or email..." onkeyup="searchTable()">
            </div>

            <?php if(!empty($guests)): ?>
            <div style="overflow-x:auto;">
                <table id="guestsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Guest</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Total Bookings</th>
                            <th>Pending</th>
                            <th>Confirmed</th>
                            <th>Checked Out</th>
                            <th>Last Booked</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($guests as $i => $g): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td>
                                <div class="user-cell">
                                    <div class="avatar"><?php echo strtoupper(substr($g->full_name, 0, 1)); ?></div>
                                    <strong><?php echo htmlspecialchars($g->full_name); ?></strong>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($g->email); ?></td>
                            <td><?php echo !empty($g->phone) ? htmlspecialchars($g->phone) : '<span style="color:#ccc;">—</span>'; ?></td>
                            <td><span class="badge badge-blue"><?php echo $g->total_bookings; ?></span></td>
                            <td><?php echo $g->pending_count > 0     ? '<span class="badge badge-orange">'.$g->pending_count.'</span>'     : '<span style="color:#ccc;">0</span>'; ?></td>
                            <td><?php echo $g->confirmed_count > 0   ? '<span class="badge badge-green">'.$g->confirmed_count.'</span>'     : '<span style="color:#ccc;">0</span>'; ?></td>
                            <td><?php echo $g->checked_out_count > 0 ? '<span class="badge badge-teal">'.$g->checked_out_count.'</span>'    : '<span style="color:#ccc;">0</span>'; ?></td>
                            <td><small><?php echo !empty($g->last_booking_date) ? date('M d, Y', strtotime($g->last_booking_date)) : '—'; ?></small></td>
                            <td><a href="<?php echo site_url('dashboard/checkin'); ?>" class="btn-view"><i class="fas fa-eye"></i> Bookings</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <p>No users have made a booking yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function searchTable() {
        var input = document.getElementById('searchInput').value.toLowerCase();
        document.querySelectorAll('#guestsTable tbody tr').forEach(function(row) {
            row.style.display = row.textContent.toLowerCase().includes(input) ? '' : 'none';
        });
    }
</script>
</body>
</html>
