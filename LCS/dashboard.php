<?php
session_start();
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = 'Admin';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LCS Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
        }

        .layout {
            display: flex;
            height: calc(100vh - 56px); 
            overflow: hidden;
        }

        .navbar {
            background-color: #2d6cdf;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 56px;
            z-index: 1030;
        }

        .navbar-brand,
        .navbar-text {
            color: #fff !important;
        }

        #sidebar {
            background-color: #343a40;
            width: 250px;
            height: 100%;
            overflow-y: auto;
            position: fixed;
            top: 56px;
            left: 0;
            transition: transform 0.3s ease-in-out;
            z-index: 1020;
        }

        #sidebar .nav-link {
            padding: 10px 15px;
            font-size: 16px;
            color: #ffffff;
        }

        #sidebar .nav-link:hover {
            background-color: #495057;
            border-radius: 5px;
        }

        #page-content {
            margin-left: 250px;
            margin-top: 56px;
            padding: 20px;
            height: calc(100vh - 56px);
            overflow-y: auto;
            flex: 1;
            background: #f4f6f9;
        }

        #main-content {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            min-height: 300px;
        }

        .stats-card {
            background: linear-gradient(135deg, #2d6cdf, #6c8efc);
            color: #fff;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0,0,0,0.15);
        }

        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 1040;
            }

            #sidebar.show {
                transform: translateX(0);
            }

            #sidebar-overlay {
                display: none;
                position: fixed;
                top: 56px;
                left: 0;
                height: 100%;
                width: 100%;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 1035;
            }

            #sidebar-overlay.active {
                display: block;
            }

            #page-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <button class="btn btn-light me-2 d-lg-none" id="toggleSidebar">☰</button>
        <a class="navbar-brand" href="#">🛠️ LCS Dashboard</a>
        <span class="ms-auto navbar-text">
            Logged in as: <?php echo htmlspecialchars($_SESSION['user']); ?>
        </span>
    </div>
</nav>

<div id="sidebar-overlay"></div>

<div class="layout">
    <!-- Sidebar -->
    <div id="sidebar" class="p-3">
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="push_job.php" class="nav-link menu-link" data-page="push_job.php">📤 Push Job</a>
            </li>
            <li class="nav-item mb-2">
                <a href="manage_job.php" class="nav-link menu-link" data-page="manage_job.php">📋 Manage Job</a>
            </li>
            <li class="nav-item mb-2">
                <a href="settings.php" class="nav-link menu-link" data-page="settings.php">⚙️ Settings</a>
            </li>
            <li class="nav-item mt-4">
                <a href="logout.php" class="nav-link text-danger">⏻ Logout</a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div id="page-content">
        <h4>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h4>
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stats-card">
                    <h5>Jobs Posted</h5>
                    <h2>42</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <h5>Active Workers</h5>
                    <h2>128</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <h5>Completed Jobs</h5>
                    <h2>86</h2>
                </div>
            </div>
        </div>

        <div id="main-content">
            <h5 class="mb-3">📊 Job Analytics</h5>
            <canvas id="jobsChart" height="120"></canvas>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        
        $('.menu-link').click(function (e) {
            e.preventDefault();
            const page = $(this).data('page');
            $('#main-content').load(page);
        });

        
        $('#toggleSidebar').click(function () {
            $('#sidebar').toggleClass('show');
            $('#sidebar-overlay').toggleClass('active');
        });

        
        $('#sidebar-overlay').click(function () {
            $('#sidebar').removeClass('show');
            $(this).removeClass('active');
        });

        
        const ctx = document.getElementById('jobsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Jobs Posted',
                    data: [5, 9, 7, 14, 10, 12],
                    backgroundColor: 'rgba(45,108,223,0.7)',
                    borderRadius: 8
                },
                {
                    label: 'Jobs Completed',
                    data: [3, 7, 5, 10, 9, 11],
                    backgroundColor: 'rgba(108, 206, 120, 0.7)',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    });
</script>

</body>
</html>
