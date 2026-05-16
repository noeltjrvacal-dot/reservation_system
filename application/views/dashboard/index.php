<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Belle's Hotel Reservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            font-size: 20px;
            font-weight: 600;
        }

        .menu-item {
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.1);
        }

        .menu-item.active {
            background: rgba(255,255,255,0.2);
            border-left: 4px solid white;
        }

        .menu-item i {
            width: 20px;
            text-align: center;
        }

        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
        }

        .top-bar {
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .top-bar h1 {
            font-size: 24px;
            color: #333;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn-logout {
            padding: 8px 20px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-logout:hover {
            background: #c0392b;
        }

        .btn-add {
            padding: 10px 25px;
            background: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add:hover {
            background: #27ae60;
        }

        .content-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .section-header h2 {
            font-size: 22px;
            color: #333;
        }

        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .room-card {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s;
        }

        .room-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transform: translateY(-5px);
        }

        .room-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .room-details {
            padding: 15px;
        }

        .room-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .room-info {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #666;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .room-info i {
            color: #2ecc71;
            width: 16px;
        }

        .room-price {
            display: inline-block;
            background: #2ecc71;
            color: white;
            padding: 5px 12px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 14px;
            margin: 10px 0;
        }

        .room-features {
            color: #666;
            font-size: 12px;
            margin-top: 8px;
        }

        .room-actions {
            display: flex;
            gap: 10px;
            margin-top: 12px;
        }

        .btn-edit, .btn-delete {
            flex: 1;
            padding: 8px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }

        .btn-edit {
            background: #3498db;
            color: white;
        }

        .btn-edit:hover {
            background: #2980b9;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 18px;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
            flex-shrink: 0;
        }

        .stat-icon.green  { background: linear-gradient(135deg, #2ecc71, #27ae60); }
        .stat-icon.orange { background: linear-gradient(135deg, #f39c12, #e67e22); }
        .stat-icon.blue   { background: linear-gradient(135deg, #3498db, #2980b9); }
        .stat-icon.purple { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
        .stat-icon.teal   { background: linear-gradient(135deg, #1abc9c, #16a085); }

        .stat-info { line-height: 1.3; }
        .stat-number { font-size: 28px; font-weight: 700; color: #333; }
        .stat-label  { font-size: 13px; color: #888; margin-top: 2px; }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Belle's Hotel Reservation</h2>
            </div>
            <a href="<?php echo site_url('dashboard'); ?>" class="menu-item active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?php echo site_url('dashboard/room_types'); ?>" class="menu-item">
                <i class="fas fa-bed"></i>
                <span>Room Type</span>
            </a>
            <a href="<?php echo site_url('dashboard'); ?>" class="menu-item">
                <i class="fas fa-door-open"></i>
                <span>Rooms</span>
            </a>
            <a href="<?php echo site_url('dashboard/checkin'); ?>" class="menu-item">
                <i class="fas fa-calendar-check"></i>
                <span>Check In</span>
            </a>
            <a href="<?php echo site_url('dashboard/guests'); ?>" class="menu-item">
                <i class="fas fa-users"></i>
                <span>Guests</span>
            </a>
        </div>

        <div class="main-content">
            <div class="top-bar">
                <h1>Belle's Hotel Reservation</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo $user['full_name']; ?></span>
                    <a href="<?php echo site_url('auth/logout'); ?>" class="btn-logout">Logout</a>
                </div>
            </div>

            <div class="stats-grid">
                <a href="<?php echo site_url('dashboard/guests'); ?>" class="stat-card">
                    <div class="stat-icon purple"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?php echo $total_bookers; ?></div>
                        <div class="stat-label">Users Booked</div>
                    </div>
                </a>
                <a href="<?php echo site_url('dashboard/checkin'); ?>" class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-calendar-alt"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?php echo $total_bookings; ?></div>
                        <div class="stat-label">Total Bookings</div>
                    </div>
                </a>
                <a href="<?php echo site_url('dashboard/checkin#pending'); ?>" class="stat-card">
                    <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?php echo $pending_count; ?></div>
                        <div class="stat-label">Pending</div>
                    </div>
                </a>
                <a href="<?php echo site_url('dashboard/checkin#confirmed'); ?>" class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?php echo $confirmed_count; ?></div>
                        <div class="stat-label">Confirmed</div>
                    </div>
                </a>
                <a href="<?php echo site_url('dashboard/checkin#checked_out'); ?>" class="stat-card">
                    <div class="stat-icon teal"><i class="fas fa-sign-out-alt"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?php echo $checked_out; ?></div>
                        <div class="stat-label">Checked Out</div>
                    </div>
                </a>
            </div>

            <div class="content-section">
                <div class="section-header">
                    <h2>Rooms</h2>
                    <a href="<?php echo site_url('dashboard/add_room'); ?>" class="btn-add">
                        <i class="fas fa-plus"></i>
                        Add Room
                    </a>
                </div>

                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success">
                        <?php echo $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-error">
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <div class="rooms-grid">
                    <?php if(!empty($rooms)): ?>
                        <?php foreach($rooms as $room): ?>
                            <div class="room-card">
                                <img src="<?php echo $room->image_url; ?>" alt="<?php echo $room->room_number; ?>" class="room-image" onerror="this.src='https://placehold.co/600x300?text=No+Image'">
                                <div class="room-details">
                                    <div class="room-title">Room <?php echo $room->room_number; ?></div>
                                    <div class="room-info">
                                        <i class="fas fa-bed"></i>
                                        <span>Type: <?php echo $room->room_type; ?></span>
                                    </div>
                                    <div class="room-price">₱<?php echo number_format($room->price, 2); ?> / night</div>
                                    <div class="room-features">
                                        Sleeps <?php echo $room->capacity; ?> people, <?php echo $room->features; ?>
                                    </div>
                                    <div class="room-actions">
                                        <a href="<?php echo site_url('dashboard/edit_room/'.$room->id); ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                        <a href="<?php echo site_url('dashboard/delete_room/'.$room->id); ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this room?');"><i class="fas fa-trash"></i> Delete</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="grid-column: 1/-1; text-align: center; padding: 40px; color: #999;">No rooms available. Click "Add Room" to create one.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
