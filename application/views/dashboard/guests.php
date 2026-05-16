<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guests - Belle's Hotel Reservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; overflow-x: hidden; }
        
        .container { display: flex; min-height: 100vh; position: relative; }

        /* --- SIDEBAR --- */
        .sidebar { 
            width: 250px; 
            background: linear-gradient(180deg, #2ecc71 0%, #27ae60 100%); 
            color: white; 
            padding: 20px 0; 
            position: fixed; 
            height: 100vh; 
            overflow-y: auto; 
            z-index: 2000; 
            transition: all 0.3s ease;
            left: 0;
        }
        .sidebar-header { padding: 0 20px 20px; border-bottom: 1px solid rgba(255,255,255,0.2); margin-bottom: 20px; }
        .sidebar-header h2 { font-size: 18px; font-weight: 600; display: flex; align-items: center; justify-content: space-between; }
        #closeSidebar { display: none; cursor: pointer; background: none; border: none; color: white; font-size: 20px; }
        .menu-item { padding: 12px 20px; color: white; text-decoration: none; display: flex; align-items: center; gap: 12px; transition: all 0.3s; }
        .menu-item:hover { background: rgba(255,255,255,0.1); }
        .menu-item.active { background: rgba(255,255,255,0.2); border-left: 4px solid white; }

        /* --- MAIN CONTENT --- */
        .main-content { flex: 1; margin-left: 250px; padding: 20px; transition: all 0.3s ease; }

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
        .burger-btn { display: none; background: #2ecc71; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer; font-size: 18px; }

        /* --- TABLE & CARDS --- */
        .content-section { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0; flex-wrap: wrap; gap: 15px; }
        
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background: #2ecc71; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #f0f0f0; color: #555; }

        .user-cell { display: flex; align-items: center; gap: 12px; }
        .avatar { width: 35px; height: 35px; border-radius: 50%; background: #2ecc71; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; }
        .badge { padding: 3px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; }
        .badge-blue { background: #dbeafe; color: #1d4ed8; }
        .btn-view { padding: 6px 12px; background: #3498db; color: white; border-radius: 5px; text-decoration: none; font-size: 12px; }

        /* --- RESPONSIVE LOGIC --- */
        @media (max-width: 992px) {
            .sidebar { left: -250px; }
            .sidebar.active { left: 0; }
            .main-content { margin-left: 0; }
            .burger-btn { display: inline-block; margin-right: 10px; }
            #closeSidebar { display: inline-block; }

            /* TRANSFORM TABLE INTO CARDS (No scrolling) */
            table, thead, tbody, th, td, tr { display: block; width: 100%; }
            thead { display: none; } /* Hide table headers */
            tr { 
                margin-bottom: 15px; 
                border: 1px solid #eee; 
                border-radius: 8px; 
                padding: 10px;
                background: #fafafa;
            }
            td { 
                text-align: right; 
                padding: 8px 10px; 
                border-bottom: 1px solid #f0f0f0;
                position: relative;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            td:last-child { border-bottom: none; }
            
            /* Add labels before the data */
            td::before {
                content: attr(data-label);
                font-weight: 700;
                color: #333;
                text-align: left;
            }
            .user-cell { justify-content: flex-end; }
        }

        @media (max-width: 576px) {
            .section-header { flex-direction: column; align-items: stretch; }
            .search-box { width: 100%; padding: 10px; }
            .user-name { display: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>
                <span><i class="fas fa-hotel"></i> Belle's Hotel</span>
                <button id="closeSidebar" onclick="toggleSidebar()"><i class="fas fa-times"></i></button>
            </h2>
        </div>
        <a href="<?php echo site_url('dashboard'); ?>" class="menu-item"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
        <a href="<?php echo site_url('dashboard/room_types'); ?>" class="menu-item"><i class="fas fa-bed"></i><span>Room Type</span></a>
        <a href="<?php echo site_url('dashboard'); ?>" class="menu-item"><i class="fas fa-door-open"></i><span>Rooms</span></a>
        <a href="<?php echo site_url('dashboard/checkin'); ?>" class="menu-item"><i class="fas fa-calendar-check"></i><span>Check In</span></a>
        <a href="<?php echo site_url('dashboard/guests'); ?>" class="menu-item active"><i class="fas fa-users"></i><span>Guests</span></a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div style="display:flex; align-items:center;">
                <button class="burger-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h1 style="margin-left:10px;">Guests</h1>
            </div>
            <div style="display:flex;align-items:center;gap:15px;">
                <span class="user-name"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($user['full_name']); ?></span>
                <a href="<?php echo site_url('auth/logout'); ?>" class="btn-view" style="background:#e74c3c;"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="content-section">
            <div class="section-header">
                <h2>Guest List <span style="font-size:14px;color:#888; font-weight: 400;"><?php echo count($guests); ?> found</span></h2>
                <input type="text" class="search-box" id="searchInput" placeholder="Search guests..." onkeyup="searchTable()" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <?php if(!empty($guests)): ?>
            <table id="guestsTable">
                <thead>
                    <tr>
                        <th>Guest</th>
                        <th>Email</th>
                        <th>Bookings</th>
                        <th>Last Booking</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($guests as $g): ?>
                    <tr>
                        <td data-label="Guest">
                            <div class="user-cell">
                                <div class="avatar"><?php echo strtoupper(substr($g->full_name, 0, 1)); ?></div>
                                <strong><?php echo htmlspecialchars($g->full_name); ?></strong>
                            </div>
                        </td>
                        <td data-label="Email"><?php echo htmlspecialchars($g->email); ?></td>
                        <td data-label="Total Bookings"><span class="badge badge-blue"><?php echo $g->total_bookings; ?></span></td>
                        <td data-label="Last Date"><?php echo !empty($g->last_booking_date) ? date('M d, Y', strtotime($g->last_booking_date)) : '—'; ?></td>
                        <td data-label="Action"><a href="<?php echo site_url('dashboard/checkin'); ?>" class="btn-view"><i class="fas fa-eye"></i> View</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <div style="text-align:center; padding: 40px; color: #999;">No guests found.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }

    function searchTable() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#guestsTable tbody tr');
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(input) ? '' : 'none';
        });
    }

    // Close sidebar on click outside
    document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('sidebar');
        const burger = document.querySelector('.burger-btn');
        if (window.innerWidth <= 992 && sidebar.classList.contains('active')) {
            if (!sidebar.contains(e.target) && !burger.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        }
    });
</script>
</body>
</html>