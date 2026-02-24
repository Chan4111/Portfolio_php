<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

$uploadDir = "../assets/uploads/";

/* =========================
   🔹 ADD PROJECT
========================= */
if (isset($_POST['add'])) {

    $title  = mysqli_real_escape_string($conn, $_POST['title']);
$desc   = mysqli_real_escape_string($conn, $_POST['description']);
$github = mysqli_real_escape_string($conn, $_POST['github_link']);

// Optional basic checks (comment kar sakte ho agar sirf escape chahiye)
// Title sirf letters aur spaces ho
if (!preg_match("/^[A-Za-z\s]+$/", $title)) {
    die("Title can only contain letters and spaces!");
}

// GitHub link basic check
if (!preg_match("/^https:\/\/github\.com\/[A-Za-z0-9_.-]+\/[A-Za-z0-9_.-]+\/?$/", $github)) {
    die("Enter a valid GitHub repository link!");
}

    $imageName = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $originalName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];

        // Create unique image name
        $imageName = time() . "_" . basename($originalName);

        move_uploaded_file($tmpName, $uploadDir . $imageName);
    }

    $query = "INSERT INTO projects (title, description, image, github_link)
              VALUES ('$title', '$desc', '$imageName', '$github')";

    if (mysqli_query($conn, $query)) {
        echo '<div style="
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        padding: 10px 15px;
        border-radius: 5px;
        text-align: center;
        margin-bottom: 15px;
        font-size: 1.1rem;
    ">
        ✅ Your project has been sent successfully!
    </div>';
        exit();
    } else {
        die("Insert Error: " . mysqli_error($conn));
    }
}


/* =========================
   🔹 DELETE PROJECT
========================= */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $res = mysqli_query($conn, "SELECT image FROM projects WHERE id=$id");
    $row = mysqli_fetch_assoc($res);

    if (!empty($row['image']) && file_exists($uploadDir . $row['image'])) {
        unlink($uploadDir . $row['image']);
    }

    mysqli_query($conn, "DELETE FROM projects WHERE id=$id");

    echo '<div style="
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        padding: 10px 15px;
        border-radius: 5px;
        text-align: center;
        margin-bottom: 15px;
        font-size: 1.1rem;
    ">
        ✅ Your Deleted has been sent successfully!
    </div>';
    exit();
}


/* =========================
   🔹 FETCH PROJECTS
========================= */
$projects = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects | Admin Panel</title>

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

        .form-control,
        .form-select {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: white;
            border-radius: 0.75rem;
            padding: 0.75rem 1.2rem;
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

        .project-preview {
            max-width: 120px;
            height: auto;
            border-radius: 0.75rem;
            border: 2px solid rgba(13, 110, 253, 0.3);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .project-preview:hover {
            transform: scale(1.05);
            border-color: #0d6efd;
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

        .btn-warning {
            transition: all 0.3s;
        }

        .btn-warning:hover {
            transform: translateY(-2px);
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
                    <i class="fa-solid fa-folder-open me-3 text-primary"></i>
                    Manage Projects
                </h2>
                <small class="text-muted">Add, edit and organize your portfolio projects</small>
            </div>
            <a href="dashboard.php" class="btn btn-outline-secondary text-white px-4">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>

        <!-- Add Project Form -->
        <div class="card mb-5">
            <div class="card-body p-4 p-md-5">
                <h4 class="mb-4 fw-semibold">Add New Project</h4>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Project Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. E-Commerce Dashboard"
                             pattern="[A-Za-z\s]+" title="Only letters allowed" required>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="2"
                                placeholder="Short project overview..." required></textarea>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">GitHub Link</label>
                            <input type="url" name="github-link"
                                    value="<?php echo htmlspecialchars($data['github'] ?? ''); ?>" class="form-control"
                                    placeholder="https://github.com/yourusername"
                                    pattern="https://(www\.)?github\.com/.*" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Project Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" required>
                            <small class="text-muted">Recommended: 1200×800 px</small>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label invisible d-block">Action</label>
                            <button type="submit" name="add" class="btn btn-primary w-100">
                                <i class="fa-solid fa-plus me-2"></i> Add Project
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Projects Table -->
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <h4 class="mb-4 fw-semibold">Your Projects</h4>

                <?php if (mysqli_num_rows($projects) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>GitHub</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($projects)): ?>
                                    <tr>
                                        <td class="fw-medium"><?php echo $row['id']; ?></td>
                                        <td>
                                            <?php if (!empty($row['image']) && file_exists($uploadDir . $row['image'])): ?>
                                                <img src="../assets/uploads/<?php echo htmlspecialchars($row['image']); ?>"
                                                    alt="<?php echo htmlspecialchars($row['title']); ?>" class="project-preview">
                                            <?php else: ?>
                                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                                    style="width:120px;height:80px;">
                                                    <i class="fa-solid fa-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-medium"><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td class="text-muted">
                                            <?php
                                            $desc = htmlspecialchars($row['description']);
                                            echo strlen($desc) > 120 ? substr($desc, 0, 117) . '...' : $desc;
                                            ?>
                                        </td>
                                        <td>
                                            <?php if (
                                                !empty($row['github_link']) &&
                                                filter_var($row['github_link'], FILTER_VALIDATE_URL) &&
                                                preg_match('/^https:\/\/github\.com\/[A-Za-z0-9_.-]+\/[A-Za-z0-9_.-]+\/?$/', trim($row['github_link']))
                                            ): ?>
                                                <a href="<?= htmlspecialchars($row['github_link'], ENT_QUOTES, 'UTF-8'); ?>"
                                                    target="_blank" rel="noopener noreferrer"
                                                    class="text-info text-decoration-none">
                                                    <i class="fa-brands fa-github me-1"></i> View Repo
                                                </a>
                                            <?php else: ?>
                                                —
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <!-- <a href="edit_project.php?id=<?php echo $row['id']; ?>"
                                                class="btn btn-warning btn-sm me-2">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </a> -->
                                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this project? This action cannot be undone.')">
                                                <i class="fa-solid fa-trash-can"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-folder-open empty-icon"></i>
                        <h5 class="text-muted mb-2">No projects added yet</h5>
                        <p class="text-muted">Use the form above to showcase your work in the portfolio.</p>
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