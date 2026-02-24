<?php
session_start();
include '../db.php';
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';

if (isset($_POST['save'])) {
    $level = $_POST['level'];
    $institute = trim($_POST['institute']);
    $year = trim($_POST['year']);
    $board = trim($_POST['board']);
    $stream = trim($_POST['stream']);
    $percentage = trim($_POST['percentage']);
    $cgpa = trim($_POST['cgpa']);
    $description = trim($_POST['description']);
    $achievements = $_POST['achievements'];

    $upload_path = "../assets/uploads/";


    if (!preg_match("/^[A-Za-z\s]+$/", $institute))
        die("Institute must contain letters only");
    if ($board && !preg_match("/^[A-Za-z\s]+$/", $board))
        die("Board must contain letters only");
    if ($stream && !preg_match("/^[A-Za-z\s]+$/", $stream))
        die("Stream must contain letters only");

    // Year format
    if (!preg_match("/^[0-9]{4}(-[0-9]{4})?$/", $year))
        die("Year must be like 2022 or 2018-2020");

    // Numbers
    if (!is_numeric($percentage))
        die("Percentage must be a number");
    if (!empty($cgpa) && !preg_match("/^\d+(\.\d+)?( \/ \d+)?$/", $cgpa))
        die("Invalid CGPA format");

    // Description → optional
    $description = mysqli_real_escape_string($conn, $description);

    /* ================= CERTIFICATE UPLOAD ================= */

    $certificate = '';

    if (!empty($_FILES['certificate']['name'])) {

        $cert_name = $_FILES['certificate']['name'];
        $cert_tmp = $_FILES['certificate']['tmp_name'];
        $cert_ext = strtolower(pathinfo($cert_name, PATHINFO_EXTENSION));

        if ($cert_ext === 'pdf') {

            $new_certificate = time() . "_certificate.pdf";
            move_uploaded_file($cert_tmp, $upload_path . $new_certificate);

            $certificate = $new_certificate;

        } else {
            die("Only PDF file allowed for Certificate.");
        }
    }


    /* ================= MARKSHEET UPLOAD ================= */

    $marksheet = '';

    if (!empty($_FILES['marksheet']['name'])) {

        $mark_name = $_FILES['marksheet']['name'];
        $mark_tmp = $_FILES['marksheet']['tmp_name'];
        $mark_ext = strtolower(pathinfo($mark_name, PATHINFO_EXTENSION));

        if ($mark_ext === 'pdf') {

            $new_marksheet = time() . "_marksheet.pdf";
            move_uploaded_file($mark_tmp, $upload_path . $new_marksheet);

            $marksheet = $new_marksheet;

        } else {
            die("Only PDF file allowed for Marksheet.");
        }
    }

    $stmt = $conn->prepare("INSERT INTO education (level, institute, year, board, stream, percentage, cgpa, status, description, achievements, certificate, marksheet) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssssss", $level, $institute, $year, $board, $stream, $percentage, $cgpa, $status, $description, $achievements, $certificate, $marksheet);

    if ($stmt->execute()) {
        $success = "Education entry added successfully!";
    } else {
        $error = "Database error: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all education entries
$educations = mysqli_query($conn, "SELECT * FROM education ORDER BY year DESC");
$conn->close();
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Education | Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            background-attachment: fixed;
            min-height: 100vh;
            color: #e2e8f0;
            padding-bottom: 3rem;
        }

        .container {
            max-width: 1300px;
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

        .form-label {
            font-weight: 500;
            color: #4285d8;
            margin-bottom: 0.45rem;
        }

        .form-control,
        .form-select {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: white;
            border-radius: 0.75rem;
            padding: 0.75rem 1.2rem;
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            background: rgba(255, 255, 255, 0.09);
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            color:#0defdf;
        }

        .form-control::placeholder,
        .form-select option:disabled {
            color: rgba(255, 255, 255, 0.4);
        }

        .input-group-text {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #94a3b8;
            border-radius: 0.75rem 0 0 0.75rem;
        }

        .btn-primary {
            background: #0d6efd;
            border: none;
            border-radius: 0.75rem;
            padding: 0.8rem 1.8rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.4);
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

        .file-link {
            color: #60a5fa;
            text-decoration: none;
            transition: all 0.2s;
        }

        .file-link:hover {
            color: #93c5fd;
            text-decoration: underline;
        }

        .alert {
            border-radius: 0.75rem;
            border: none;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 1rem;
            color: #94a3b8;
        }

        .empty-icon {
            font-size: 5rem;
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
                    <i class="fa-solid fa-graduation-cap me-3 text-primary"></i>
                    Manage Education
                </h2>
                <small class="text-muted">Add, view and manage your educational qualifications</small>
            </div>
            <a href="dashboard.php" class="btn btn-outline-secondary text-white">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>

        <div class="card mb-5">
            <div class="card-body p-4 p-md-5">
                <h4 class="mb-4 fw-semibold">Add New Education Entry</h4>

                <?php if ($success): ?>
                    <div class="alert alert-success d-flex align-items-center">
                        <i class="fa-solid fa-check-circle me-3 fs-4"></i>
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php elseif ($error): ?>
                    <div class="alert alert-danger d-flex align-items-center">
                        <i class="fa-solid fa-triangle-exclamation me-3 fs-4"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Level</label>
                            <select name="level" class="form-select" required>
                                <option value="">Select Level</option>
                                <option value="Class 10">Class 10</option>
                                <option value="Class 12">Class 12</option>
                                <option value="Graduation">Graduation</option>
                                <option value="Post Graduation">Post Graduation</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Institute / School / University</label>
                            <input type="text" name="institute" class="form-control" required
                                placeholder="e.g. Kendriya Vidyalaya or IIT BHU" pattern="[A-Za-z\s]+"
                                title="Only letters and spaces allowed">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Year</label>
                            <input type="text" name="year" class="form-control" required
                                placeholder="e.g. 2018-2020 or 2022" pattern="^[0-9]{4}(-[0-9]{4})?$"
                                title="Enter valid year or range e.g. 2022 or 2018-2020">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Board / University</label>
                            <input type="text" name="board" class="form-control" placeholder="e.g. CBSE, AKTU, BHU"
                                pattern="[A-Za-z\s]*" title="Only letters and spaces allowed">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Stream / Specialization</label>
                            <input type="text" name="stream" class="form-control"
                                placeholder="e.g. Science, Computer Science" pattern="[A-Za-z\s]*"
                                title="Only letters and spaces allowed">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Percentage</label>
                            <input type="text" name="percentage" class="form-control" placeholder="e.g. 92.4"
                                pattern="^\d{1,3}(\.\d+)?$" title="Enter valid number, e.g. 92.4">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">CGPA</label>
                            <input type="text" name="cgpa" class="form-control" placeholder="e.g. 9.2 / 10"
                                pattern="^\d{1,2}(\.\d+)?( \/ \d+)?$" title="Enter valid CGPA, e.g. 9.2 or 9.2 / 10">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="Completed">Completed</option>
                                <option value="Ongoing">Ongoing</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description / Notes</label>
                            <textarea name="description" class="form-control" rows="3"
                                placeholder="Any additional details, projects, etc."></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Achievements / Awards</label>
                            <textarea name="achievements" class="form-control" rows="3"
                                placeholder="e.g. School topper, Scholarship recipient..."></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Certificate (PDF)</label>
                            <input type="file" name="certificate" class="form-control" accept=".pdf">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Marksheet (PDF)</label>
                            <input type="file" name="marksheet" class="form-control" accept=".pdf">
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" name="save" class="btn btn-primary btn-lg px-5">
                                <i class="fa-solid fa-plus me-2"></i> Add Education
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4 p-md-5">
                <h4 class="mb-4 fw-semibold">Existing Education Records</h4>

                <?php if (mysqli_num_rows($educations) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Level</th>
                                    <th>Institute</th>
                                    <th>Year</th>
                                    <th>Board</th>
                                    <th>Stream</th>
                                    <th>Percentage</th>
                                    <th>CGPA</th>
                                    <th>Status</th>
                                    <th>Certificate</th>
                                    <th>Marksheet</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($edu = mysqli_fetch_assoc($educations)): ?>
                                    <tr>
                                        <td class="fw-medium"><?php echo htmlspecialchars($edu['level']); ?></td>
                                        <td><?= htmlspecialchars($edu['institute']); ?></td>

                                        <td>
                                            <?= is_numeric($edu['year']) ? intval($edu['year']) : '—'; ?>
                                        </td>

                                        <td><?= htmlspecialchars($edu['board'] ?: '—'); ?></td>
                                        <td><?= htmlspecialchars($edu['stream'] ?: '—'); ?></td>

                                        <td>
                                            <?= is_numeric($edu['percentage']) ? floatval($edu['percentage']) : '—'; ?>
                                        </td>

                                        <td>
                                            <?= is_numeric($edu['cgpa']) ? floatval($edu['cgpa']) : '—'; ?>
                                        </td>
                                        <td><span
                                                class="badge bg-<?php echo $edu['status'] === 'Completed' ? 'success' : 'warning'; ?>">
                                                <?php echo htmlspecialchars($edu['status']); ?>
                                            </span></td>
                                        <td>
                                            <?php if ($edu['certificate']): ?>
                                                <a href="../assets/uploads/<?php echo $edu['certificate']; ?>" target="_blank"
                                                    class="file-link">
                                                    <i class="fa-solid fa-file-pdf me-1"></i> View
                                                </a>
                                            <?php else: ?>—<?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($edu['marksheet']): ?>
                                                <a href="../assets/uploads/<?php echo $edu['marksheet']; ?>" target="_blank"
                                                    class="file-link">
                                                    <i class="fa-solid fa-file-pdf me-1"></i> View
                                                </a>
                                            <?php else: ?>—<?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="delete_edu.php?id=<?= intval($edu['id']); ?>"
                                                onclick="return confirm('Are you sure you want to delete this row?')"
                                                class="text-danger text-decoration-none">
                                                <i class="fa-solid fa-trash me-1"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-book-open empty-icon"></i>
                        <h5 class="text-muted mb-2">No education entries yet</h5>
                        <p class="text-muted">Add your qualifications using the form above.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>