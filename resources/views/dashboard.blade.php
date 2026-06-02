<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        a, a * {
            text-decoration: none !important;
        }

        h1, h2, h3, h4, h5, h6, p {
            text-decoration: none;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand {
            padding: 0 20px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 20px;
        }

        .sidebar-brand h4 {
            margin: 0;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin: 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: #ffc107;
            padding-left: 25px;
        }

        .sidebar-menu i {
            width: 25px;
            margin-right: 15px;
            font-size: 1.2rem;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-menu span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Main Content Area */
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 30px;
        }

        /* Header */
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header > div:first-child {
            flex: 1;
            min-width: 200px;
        }

        .header h1 {
            margin: 0;
            color: #333;
            font-size: 2rem;
            font-weight: 700;
        }

        .header p {
            color: #999;
            margin: 8px 0 0 0 !important;
            font-size: 0.95rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-profile img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Cards */
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .row {
            margin-right: 0;
            margin-left: 0;
        }

        .row > div {
            margin-bottom: 20px;
        }

        .stat-card-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: inline-block;
        }

        .stat-card-value {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin: 10px 0;
            text-decoration: none;
        }

        .stat-card-label {
            color: #999;
            font-size: 0.9rem;
            text-decoration: none;
        }

        .stat-card.blue .stat-card-icon {
            color: #667eea;
        }

        .stat-card.green .stat-card-icon {
            color: #48bb78;
        }

        .stat-card.orange .stat-card-icon {
            color: #ed8936;
        }

        .stat-card.red .stat-card-icon {
            color: #f56565;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .main-content {
                padding: 20px;
            }

            .header {
                padding: 15px 20px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px 0;
            }

            .sidebar-menu a {
                padding: 10px 15px;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .dashboard-container {
                flex-direction: column;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .user-profile {
                width: 100%;
            }

            .header h1 {
                font-size: 1.5rem;
            }

            .header p {
                font-size: 0.85rem;
            }

            .col-md-6, .col-lg-3 {
                margin-bottom: 15px;
            }

            .col-lg-8, .col-lg-4 {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .sidebar-brand h4 {
                font-size: 1.2rem;
            }

            .sidebar-menu i {
                width: 20px;
                margin-right: 10px;
                font-size: 1rem;
            }

            .header h1 {
                font-size: 1.2rem;
            }

            .stat-card-icon {
                font-size: 2rem;
            }

            .stat-card-value {
                font-size: 1.5rem;
            }

            .main-content {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h4><i class="fa-solid fa-person-dress"></i> power puff girls </h4>
            </div>
            <ul class="sidebar-menu">
                <li><a href="#" class="active"><i class="fas fa-home"></i> <span>Homies</span></a></li>
                <li><a href="#"><i class="fa-brands fa-shopify"></i> <span>Shopifyyy</span></a></li>
                <li><a href="#"><i class="fa-solid fa-person"></i> <span>Users</span></a></li>
                <li><a href="#"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
                <li><a href="#"><i class="fas fa-envelope"></i> <span>Messages</span></a></li>
                <li><a href="#"><i class="fas fa-bell"></i> <span>Notifications</span></a></li>
                <li><a href="#"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div>
                    <h1>Wazzup niks! 👋</h1>
                    <p style="color: #999; margin: 5px 0 0 0;">Here's what's happening with your business today</p>
                </div>
                <div class="user-profile">
                    <div style="text-align: left;">
                        <p style="margin: 0; font-weight: 600; color: #333;">Neca Subasos</p>
                        <p style="margin: 0; font-size: 0.85rem; color: #999;">Admin</p>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card blue">
                        <div class="stat-card-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-card-value">1,245</div>
                        <div class="stat-card-label">Total Users</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card green">
                        <div class="stat-card-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-card-value">$45.2k</div>
                        <div class="stat-card-label">Total Revenue</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card orange">
                        <div class="stat-card-icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <div class="stat-card-value">3,820</div>
                        <div class="stat-card-label">Total Orders</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card red">
                        <div class="stat-card-icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="stat-card-value">42</div>
                        <div class="stat-card-label">Pending Issues</div>
                    </div>
                </div>
            </div>

           
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add active state to sidebar menu
        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
