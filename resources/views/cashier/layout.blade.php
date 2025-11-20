<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Crystal Hotel Cashier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0f1a30;
            --secondary-blue: #1e2f4d;
            --accent-blue: #3b82f6;
            --light-blue: #e6f0ff;
            --gold: #d4af37;
            --light-gold: #f5e8c8;
            --white: #ffffff;
            --light-gray: #f8fafc;
            --text-dark: #1e293b;
            --text-light: #64748b;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            background: var(--primary-blue);
            color: white;
            height: 100vh;
            position: fixed;
            width: 250px;
            transition: all 0.3s;
        }

        .sidebar-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid var(--secondary-blue);
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .sidebar-menu li {
            margin: 5px 0;
        }

        .sidebar-menu a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: var(--secondary-blue);
            color: white;
            border-left-color: var(--gold);
        }

        .sidebar-menu a i {
            width: 20px;
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }

        .navbar-cashier {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid var(--accent-blue);
        }

        .stat-card.primary { border-left-color: var(--accent-blue); }
        .stat-card.success { border-left-color: #28a745; }
        .stat-card.warning { border-left-color: #ffc107; }
        .stat-card.danger { border-left-color: #dc3545; }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-blue);
        }

        .stat-label {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .table-responsive {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .badge-pending { background: #ffc107; color: #000; }
        .badge-confirmed { background: #28a745; color: white; }
        .badge-completed { background: #17a2b8; color: white; }
        .badge-cancelled { background: #dc3545; color: white; }
        .badge-waiting { background: #6c757d; color: white; }

        .btn-cashier {
            background: var(--accent-blue);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .btn-cashier:hover {
            background: var(--secondary-blue);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h4><i class="fas fa-hotel"></i> Crystal Hotel</h4>
            <small>Cashier Dashboard</small>
        </div>

        <ul class="sidebar-menu">
            <li><a href="{{ route('cashier.dashboard') }}" class="{{ request()->routeIs('cashier.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a></li>
            <li><a href="{{ route('cashier.bookings') }}" class="{{ request()->routeIs('cashier.bookings*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i> Bookings
            </a></li>
            <li><a href="{{ route('cashier.offline.booking.form') }}" class="{{ request()->routeIs('cashier.offline*') ? 'active' : '' }}">
                <i class="fas fa-plus-circle"></i> Booking Offline
            </a></li>
            <li><a href="{{ route('cashier.payments') }}" class="{{ request()->routeIs('cashier.payments*') ? 'active' : '' }}">
                <i class="fas fa-credit-card"></i> Payments
            </a></li>
            <li><a href="{{ route('cashier.refunds') }}" class="{{ request()->routeIs('cashier.refunds*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i> Refunds
            </a></li>
            <li><a href="{{ route('cashier.reports') }}" class="{{ request()->routeIs('cashier.reports*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Reports
            </a></li>
            <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar navbar-cashier">
            <div class="container-fluid">
                <h5 class="mb-0">@yield('title')</h5>
                <div class="d-flex align-items-center">
                    <span class="me-3"><i class="fas fa-user-circle"></i> {{ auth()->user()->name }}</span>
                    <span class="badge bg-primary">Kasir</span>
                </div>
            </div>
        </nav>

        <!-- Content -->
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto dismiss alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>
