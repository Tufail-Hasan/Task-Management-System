<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Management Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

    <style>
        body {
            background: #f4f6f9;
        }

        /* Navbar */
        .navbar-custom {
            background: #0d6efd;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            background: #1e293b;
            color: white;
            position: fixed;
            width: 240px;
            padding-top: 20px;
        }

        .sidebar a {
            color: #cbd5e1;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #334155;
            color: #fff;
            padding-left: 25px;
        }

        /* Main content */
        .content {
            margin-left: 240px;
            padding: 25px;
            min-height: calc(100vh - 120px);
        }

        /* Footer */
        .footer {
            margin-left: 240px;
            background: #0f172a;
            color: white;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container-fluid">

        <span class="navbar-brand fw-bold">
            🗂️ Task Management System
        </span>

        <div class="ms-auto text-white">
            Welcome, User 👋
        </div>

    </div>
</nav>


<!-- ================= SIDEBAR ================= -->
<div class="sidebar">

    <h5 class="text-center mb-4">📊 Dashboard</h5>

    <a href="{{ route('projects.index') }}">
        <i class="fa-solid fa-folder-open me-2"></i> Projects
    </a>

    <a href="{{ route('tasks.index') }}">
        <i class="fa-solid fa-list-check me-2"></i> Tasks
    </a>

    <a href="{{ route('team-members.index') }}">
        <i class="fa-solid fa-users me-2"></i> Team Members
    </a>

    <a href="{{ route('deadlines.index') }}">
        <i class="fa-solid fa-calendar-days me-2"></i> Deadlines
    </a>

    <a href="{{ route('progress.index') }}">
        <i class="fa-solid fa-chart-line me-2"></i> Progress Tracking
    </a>

</div>


<!-- ================= MAIN CONTENT ================= -->
<div class="content">

    <h2 class="mb-4">Dashboard Overview 📈</h2>

    <div class="row">

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5>Total Projects</h5>
                    <h2 class="text-primary">12</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5>Total Tasks</h5>
                    <h2 class="text-success">58</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5>Team Members</h5>
                    <h2 class="text-warning">9</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5>Pending Tasks</h5>
                    <h2 class="text-danger">14</h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Page Content Area -->
    <div class="mt-5">
        @yield('content')
    </div>

</div>


<!-- ================= FOOTER ================= -->
<div class="footer">
    © {{ date('Y') }} Task Management System | All Rights Reserved
</div>


</body>
</html>
