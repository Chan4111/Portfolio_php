<?php
session_start();
include '../db.php';
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

// Add Skill
if (isset($_POST['add'])) {
    $skill = $_POST['skill_name'];
    $percent = $_POST['percentage'];
    mysqli_query($conn, "INSERT INTO skills (skill_name, percentage) VALUES ('$skill', '$percent')");
}

// Delete Skill
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM skills WHERE id=$id");
    header("Location: manage_skills.php");
}

// Fetch Skills
$skills = mysqli_query($conn, "SELECT * FROM skills");
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Skills | Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            background-attachment: fixed;
            min-height: 100vh;
            color: #e2e8f0;
            padding-bottom: 4rem;
        }

        .container {
            max-width: 1100px;
        }

        .page-header {
            background: rgba(30, 41, 59, 0.75);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            padding: 1.5rem;
            margin: 2rem 0;
            border: 1px solid rgba(255, 255, 255, 0.07);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45);
        }

        .card {
            background: rgba(30, 41, 59, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-6px);
        }

        .form-control {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: white;
            border-radius: 0.75rem;
            padding: 0.75rem 1.2rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.09);
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .btn-primary {
            background: #0d6efd;
            border: none;
            border-radius: 0.75rem;
            padding: 0.8rem 1.6rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.4);
        }

        .btn-danger:hover {
            transform: scale(1.08);
            box-shadow: 0 6px 15px rgba(239, 68, 68, 0.4);
        }

        .table {
            background: rgba(30, 41, 59, 0.85);
            border-radius: 0.75rem;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .table th {
            background: rgba(15, 23, 42, 0.9);
            color: #94a3b8;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.4px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .table td {
            vertical-align: middle;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .table tbody tr:hover {
            background: rgba(59, 130, 246, 0.12);
        }

        .progress {
            height: 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            overflow: hidden;
            margin-bottom: 0;
        }

        .progress-bar {
            background: linear-gradient(90deg, #0d6efd, #60a5fa);
            transition: width 0.6s ease;
        }

        .skill-percentage {
            font-weight: 600;
            min-width: 60px;
            text-align: right;
        }

        .empty-state {
            text-align: center;
            padding: 5rem 1rem;
            color: #94a3b8;
        }

        .empty-icon {
            font-size: 5.5rem;
            color: rgba(148, 163, 184, 0.3);
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-bold">
                    <i class="fa-solid fa-gears me-3 text-primary"></i>
                    Manage Skills
                </h2>
                <small class="text-muted">Add and manage your technical/professional skills with proficiency
                    levels</small>
            </div>
            <a href="dashboard.php" class="btn btn-outline-secondary text-white px-4">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>

        <!-- Add Skill Form -->
        <div class="card mb-5">
            <div class="card-body p-4 p-md-5">
                <h4 class="mb-4 fw-semibold">Add New Skill</h4>

                <form method="POST">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">Skill Name</label>
                            <input type="text" name="skill_name" class="form-control"
                                placeholder="e.g. React.js, UI/UX Design, Python" required pattern="^[A-Za-z\s,]+$"
                                title="Only letters, spaces, and commas are allowed">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Proficiency (%)</label>
                            <input type="number" name="percentage" class="form-control" min="0" max="100" step="0.01"
                                placeholder="e.g. 85" required title="Enter a valid percentage between 0 and 100">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label invisible d-block">Action</label>
                            <button type="submit" name="add" class="btn btn-primary w-100">
                                <i class="fa-solid fa-plus me-2"></i> Add Skill
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Skills Table -->
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <h4 class="mb-4 fw-semibold">Your Skills</h4>

                <?php if (mysqli_num_rows($skills) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Skill</th>
                                    <th>Proficiency</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($skills)): ?>
                                    <tr>
                                        <td class="fw-medium"><?php echo $row['id']; ?></td>
                                        <td class="fw-medium"><?php echo htmlspecialchars($row['skill_name']); ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="flex-grow-1">
                                                    <div class="progress">
                                                        <div class="progress-bar" role="progressbar"
                                                            style="width: <?php echo $row['percentage']; ?>%"
                                                            aria-valuenow="<?php echo $row['percentage']; ?>" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                                <span class="skill-percentage text-info">
                                                    <?php echo $row['percentage']; ?>%
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this skill? This cannot be undone.')">
                                                <i class="fa-solid fa-trash-can me-1"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-gears empty-icon"></i>
                        <h5 class="text-muted mb-2">No skills added yet</h5>
                        <p class="text-muted">Use the form above to showcase your technical skills.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script>
        const skillInput = document.querySelector('input[name="skill_name"]');

        skillInput.addEventListener('input', function () {
            // Sirf letters, spaces, commas allow
            this.value = this.value.replace(/[^A-Za-z\s,]/g, '');
        });
    </script>
    <script>
        const percentageInput = document.querySelector('input[name="percentage"]');

        percentageInput.addEventListener('input', function () {
            let val = parseFloat(this.value);
            if (val < 0) this.value = 0;
            if (val > 100) this.value = 100;
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>