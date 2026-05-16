<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Types - Belle's Hotel Reservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: linear-gradient(180deg, #2ecc71 0%, #27ae60 100%); color: white; padding: 20px 0; position: fixed; height: 100vh; overflow-y: auto; }
        .sidebar-header { padding: 0 20px 20px; border-bottom: 1px solid rgba(255,255,255,0.2); margin-bottom: 20px; }
        .sidebar-header h2 { font-size: 20px; font-weight: 600; }
        .menu-item { padding: 12px 20px; color: white; text-decoration: none; display: flex; align-items: center; gap: 12px; transition: all 0.3s; cursor: pointer; }
        .menu-item:hover { background: rgba(255,255,255,0.1); }
        .menu-item.active { background: rgba(255,255,255,0.2); border-left: 4px solid white; }
        .menu-item i { width: 20px; text-align: center; }
        .main-content { flex: 1; margin-left: 250px; padding: 20px; }
        .top-bar { background: white; padding: 15px 25px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .top-bar h1 { font-size: 24px; color: #333; }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .btn-logout { padding: 8px 20px; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .content-section { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .types-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; margin-top: 20px; }
        .type-card { border: 2px solid #e0e0e0; border-radius: 10px; padding: 20px; text-align: center; transition: all 0.3s; cursor: pointer; }
        .type-card:hover { border-color: #2ecc71; transform: translateY(-5px); box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .type-icon { font-size: 48px; color: #2ecc71; margin-bottom: 15px; }
        .type-name { font-size: 20px; font-weight: 600; color: #333; margin-bottom: 10px; }
        .type-desc { color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="sidebar-header"><h2>Belle's Hotel Reservation</h2></div>
            <a href="<?php echo site_url('dashboard'); ?>" class="menu-item"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="<?php echo site_url('dashboard/room_types'); ?>" class="menu-item active"><i class="fas fa-bed"></i><span>Room Type</span></a>
            <a href="<?php echo site_url('dashboard'); ?>" class="menu-item"><i class="fas fa-door-open"></i><span>Rooms</span></a>
            <a href="<?php echo site_url('dashboard/check_in'); ?>" class="menu-item"><i class="fas fa-calendar-check"></i><span>Check In</span></a>
            <a href="<?php echo site_url('dashboard/guests'); ?>" class="menu-item"><i class="fas fa-users"></i><span>Guests</span></a>
        </div>
        <div class="main-content">
            <div class="top-bar">
                <h1>Room Types</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo $user['full_name']; ?></span>
                    <a href="<?php echo site_url('auth/logout'); ?>" class="btn-logout">Logout</a>
                </div>
            </div>
            <div class="content-section">
                <h2>Available Room Types</h2>
                <div class="types-grid">
                    <a href="<?php echo site_url('dashboard/filter_rooms/Standard-Room'); ?>" style="text-decoration: none; color: inherit;">
                        <div class="type-card">
                            <div class="type-icon"><i class="fas fa-bed"></i></div>
                            <div class="type-name">Standard Room</div>
                            <div class="type-desc">Basic amenities, comfortable stay</div>
                        </div>
                    </a>
                    <a href="<?php echo site_url('dashboard/filter_rooms/Deluxe-Room'); ?>" style="text-decoration: none; color: inherit;">
                        <div class="type-card">
                            <div class="type-icon"><i class="fas fa-bed"></i></div>
                            <div class="type-name">Deluxe Room</div>
                            <div class="type-desc">Enhanced comfort with premium features</div>
                        </div>
                    </a>
                    <a href="<?php echo site_url('dashboard/filter_rooms/Double-Room'); ?>" style="text-decoration: none; color: inherit;">
                        <div class="type-card">
                            <div class="type-icon"><i class="fas fa-bed"></i></div>
                            <div class="type-name">Double Room</div>
                            <div class="type-desc">Spacious room with double bed</div>
                        </div>
                    </a>
                    <a href="<?php echo site_url('dashboard/filter_rooms/Suite-Room'); ?>" style="text-decoration: none; color: inherit;">
                        <div class="type-card">
                            <div class="type-icon"><i class="fas fa-home"></i></div>
                            <div class="type-name">Suite Room</div>
                            <div class="type-desc">Luxury suite with separate living area</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
