<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

// Fetch counts for overview
$skills_count    = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM skills"));
$projects_count  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM projects"));
$messages_count  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM contact_messages"));
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
        }
        body {
            min-height: 100vh;
            background-color: var(--bs-body-bg);
        }
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            width: var(--sidebar-width);
            padding: 1rem 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
            overflow-y: auto;
            background-color: var(--bs-dark);
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.85);
            padding: 0.75rem 1.25rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,.15);
        }
        .sidebar-heading {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            opacity: .6;
            padding: 0.5rem 1.25rem;
            margin-top: 1rem;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 1.5rem 2rem;
        }
        .card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
        }
        .card-header-icon {
            font-size: 2.2rem;
            opacity: 0.9;
        }
        @media (max-width: 992px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<nav class="sidebar d-flex flex-column">
    <div class="px-3 py-4 text-center">
        <h4 class="mb-0 fw-bold">Admin Panel</h4>
        <small>Portfolio Management</small>
    </div>
    <hr class="my-2 mx-3 opacity-25">

    <ul class="nav flex-column mb-auto px-2">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link active">
                <i class="fa-solid fa-gauge me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="manage_skills.php" class="nav-link">
                <i class="fa-solid fa-gears me-2"></i> Skills
            </a>
        </li>
        <li class="nav-item">
            <a href="manage_project.php" class="nav-link">
                <i class="fa-solid fa-folder-open me-2"></i> Projects
            </a>
        </li>
        <li class="nav-item">
            <a href="edit_about.php" class="nav-link">
                <i class="fa-solid fa-user me-2"></i> About Section
            </a>
        </li>
        <li class="nav-item">
            <a href="education.php" class="nav-link">
                <i class="fa-solid fa-user me-2"></i> Education
            </a>
        </li>
        <li class="nav-item">
            <a href="manage_messages.php" class="nav-link">  <!-- assuming you have this -->
                <i class="fa-solid fa-envelope me-2"></i> Messages
                <?php if ($messages_count > 0): ?>
                    <span class="badge bg-danger ms-2"><?php echo $messages_count; ?></span>
                <?php endif; ?>
            </a>
        </li>
    </ul>

    <hr class="my-2 mx-3 opacity-25">

    <div class="px-3">
        <a href="/portfolio/logout.php" class="btn btn-outline-light w-100">
            <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
        </a>
    </div>
</nav>

<!-- Main content -->
<main class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['admin']); ?></h2>
            <small class="text-muted">Here's what's happening with your portfolio</small>
        </div>
        <div class="text-nowrap">
            <!-- You can add date filter, new entry button etc. here later -->
        </div>
    </div>

    <div class="row g-4">
        <!-- Skills -->
        <div class="col-md-6 col-lg-4">
            <div class="card bg-primary text-white h-100">
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <i class="fa-solid fa-gears card-header-icon mb-3"></i>
                    <h5 class="card-title">Skills</h5>
                    <h2 class="display-5 fw-bold mb-3"><?php echo $skills_count; ?></h2>
                    <a href="manage_skills.php" class="btn btn-light btn-sm mt-2">Manage Skills</a>
                </div>
            </div>
        </div>

        <!-- Projects -->
        <div class="col-md-6 col-lg-4">
            <div class="card bg-success text-white h-100">
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <i class="fa-solid fa-folder-open card-header-icon mb-3"></i>
                    <h5 class="card-title">Projects</h5>
                    <h2 class="display-5 fw-bold mb-3"><?php echo $projects_count; ?></h2>
                    <div class="d-grid gap-2 d-md-flex justify-content-center mt-2">
                        <a href="manage_project.php" class="btn btn-light btn-sm">Manage Projects</a>
                    </div>
                </div>
            </div>
        </div>
         <!-- About / Other quick action -->
        <div class="col-md-6 col-lg-4">
            <div class="card bg-info text-white h-100">
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <i class="fa-solid fa-user card-header-icon mb-3"></i>
                    <h5 class="card-title">About Section</h5>
                    <h2 class="display-5 fw-bold mb-3">—</h2>
                    <a href="edit_about.php" class="btn btn-light btn-sm mt-2">Edit About</a>
                </div>
            </div>
        </div>
         <!--- education-->
        <div class="col-md-6 col-lg-4">
            <div class="card bg-info text-white h-100">
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <i class="fa-solid fa-user card-header-icon mb-3"></i>
                    <h5 class="card-title">Education</h5>
                    <h2 class="display-5 fw-bold mb-3">—</h2>
                    <a href="education.php" class="btn btn-light btn-sm mt-2">Edit Education</a>
                </div>
            </div>
        </div>
    </div>

    <!-- You can add charts, recent activity, quick stats etc. below -->
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>