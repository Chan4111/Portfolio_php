<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

// Fetch existing data
$query = mysqli_query($conn, "SELECT * FROM about LIMIT 1");
$data = mysqli_fetch_assoc($query);

// Initialize messages
$success = '';
$error = '';

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $bio = $_POST['bio'];
    $github = $_POST['github'];
    $linkedin = $_POST['linkedin'];
    $leetcode = $_POST['leetcode'];
    $email = $_POST['email'];

    $upload_path = "../assets/uploads/";

    /* ================= IMAGE UPLOAD ================= */

    $image = $data['profile_image'] ?? '';

    if (!empty($_FILES['profile_image']['name'])) {

        $image_name = $_FILES['profile_image']['name'];
        $temp = $_FILES['profile_image']['tmp_name'];
        $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));

        $allowed_image = ['jpg', 'jpeg', 'png'];

        if (in_array($image_ext, $allowed_image)) {

            $new_image_name = time() . "_profile." . $image_ext;
            move_uploaded_file($temp, $upload_path . $new_image_name);

            // delete old image
            if (!empty($data['profile_image']) && file_exists($upload_path . $data['profile_image'])) {
                unlink($upload_path . $data['profile_image']);
            }

            $image = $new_image_name;

        } else {
            die("Only JPG, JPEG, PNG files allowed for profile image.");
        }
    }


    /* ================= RESUME UPLOAD ================= */

    $resume = $data['resume'] ?? '';

    if (!empty($_FILES['resume']['name'])) {

        $resume_name = $_FILES['resume']['name'];
        $temp = $_FILES['resume']['tmp_name'];
        $resume_ext = strtolower(pathinfo($resume_name, PATHINFO_EXTENSION));

        if ($resume_ext === 'pdf') {

            $new_resume_name = time() . "_resume.pdf";
            move_uploaded_file($temp, $upload_path . $new_resume_name);

            $resume = $new_resume_name;

        } else {
            die("Only PDF file allowed for Resume.");
        }
    }


    /* ================= CV UPLOAD ================= */

    $cv = $data['cv'] ?? '';

    if (!empty($_FILES['cv']['name'])) {

        $cv_name = $_FILES['cv']['name'];
        $temp = $_FILES['cv']['tmp_name'];
        $cv_ext = strtolower(pathinfo($cv_name, PATHINFO_EXTENSION));

        if ($cv_ext === 'pdf') {

            $new_cv_name = time() . "_cv.pdf";
            move_uploaded_file($temp, $upload_path . $new_cv_name);

            $cv = $new_cv_name;

        } else {
            die("Only PDF file allowed for CV.");
        }
    }

    // Use prepared statement to avoid SQL injection
    if ($data) { // UPDATE
        $stmt = $conn->prepare("UPDATE about SET name=?, bio=?, profile_image=?, github=?, linkedin=?, leetcode=?, email=?, resume=?, cv=? WHERE id=?");
        $stmt->bind_param(
            "sssssssssi",
            $name,
            $bio,
            $image,
            $github,
            $linkedin,
            $leetcode,
            $email,
            $resume,
            $cv,
            $data['id']
        );
    } else { // INSERT
        $stmt = $conn->prepare("INSERT INTO about (name, bio, profile_image, github, linkedin, leetcode, email, resume, cv) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "sssssssss",
            $name,
            $bio,
            $image,
            $github,
            $linkedin,
            $leetcode,
            $email,
            $resume,
            $cv
        );
    }

    if ($stmt->execute()) {
        $success = "About section updated successfully!";
    } else {
        $error = "Database error: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit About Section | Admin Panel</title>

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

        .profile-preview {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid rgba(13, 110, 253, 0.4);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
            transition: all 0.3s ease;
        }

        .profile-preview:hover {
            transform: scale(1.05);
            border-color: #0d6efd;
        }

        .form-label {
            font-weight: 500;
            color: #cbd5e1;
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

        .form-control:focus {
            background: rgba(255, 255, 255, 0.09);
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .input-group-text {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #94a3b8;
            border-radius: 0.75rem 0 0 0.75rem;
        }

        .social-icon {
            width: 38px;
            text-align: center;
            color: #94a3b8;
        }

        .btn-primary {
            background: #0d6efd;
            border: none;
            border-radius: 0.75rem;
            padding: 0.85rem 2rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.4);
        }

        .btn-outline-secondary {
            border-color: #475569;
            color: #cbd5e1;
        }

        .btn-outline-secondary:hover {
            background: #475569;
            color: white;
        }

        .file-link {
            color: #60a5fa;
            text-decoration: none;
        }

        .file-link:hover {
            color: #93c5fd;
            text-decoration: underline;
        }

        .alert {
            border-radius: 0.75rem;
            border: none;
        }

        .form-section-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 2rem 0 1.2rem;
            color: #94a3b8;
            border-bottom: 1px solid rgba(148, 163, 184, 0.2);
            padding-bottom: 0.5rem;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-bold">
                    <i class="fa-solid fa-user-edit me-3 text-primary"></i>
                    Edit About Section
                </h2>
                <small class="text-muted">Update your personal introduction, profile picture, social links &
                    documents</small>
            </div>
            <a href="dashboard.php" class="btn btn-outline-secondary px-4">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>

        <div class="card">
            <div class="card-body p-4 p-md-5">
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
                    <!-- Basic Info -->
                    <h5 class="form-section-title">Basic Information</h5>
                    <div class="row g-4">
                        <div class="col-md-8">
                            <div class="mb-4">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name"
                                    value="<?php echo htmlspecialchars($data['name'] ?? ''); ?>" class="form-control"
                                    required placeholder="Your full name as you want it displayed">
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Bio / Short Description</label>
                                <textarea name="bio" class="form-control" rows="5" required
                                    placeholder="Write a short professional summary about yourself..."><?php echo htmlspecialchars($data['bio'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <div class="col-md-4 text-center">
                            <label class="form-label d-block mb-3">Profile Image</label>
                            <?php if (!empty($data['profile_image'])): ?>
                                <img src="../assets/uploads/<?php echo htmlspecialchars($data['profile_image']); ?>"
                                    alt="Current Profile" class="profile-preview mb-3">
                                <p class="text-muted small">Current image</p>
                            <?php else: ?>
                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                    style="width:140px;height:140px;">
                                    <i class="fa-solid fa-user fa-3x text-muted"></i>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="profile_image" class="form-control" accept="image/*">
                            <small class="text-muted d-block mt-2">Recommended: 400×400 px, JPG/PNG</small>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <h5 class="form-section-title">Social & Contact Links</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <span class="input-group-text social-icon"><i class="fa-brands fa-github"></i></span>
                                <input type="url" name="github"
                                    value="<?php echo htmlspecialchars($data['github'] ?? ''); ?>" class="form-control"
                                    placeholder="https://github.com/yourusername"
                                    pattern="https://(www\.)?github\.com/.*" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <span class="input-group-text social-icon"><i class="fa-brands fa-linkedin"></i></span>
                                <input type="url" name="linkedin"
                                    value="<?php echo htmlspecialchars($data['linkedin'] ?? ''); ?>"
                                    class="form-control" placeholder="https://linkedin.com/in/yourname"
                                    pattern="https://(www\.)?linkedin\.com/in/.*" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <span class="input-group-text social-icon"><i class="fa-solid fa-code"></i></span>
                                <input type="url" name="leetcode"
                                    value="<?php echo htmlspecialchars($data['leetcode'] ?? ''); ?>"
                                    class="form-control" placeholder="https://leetcode.com/yourusername"
                                    pattern="https://(www\.)?leetcode\.com/[^/]+/?" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <span class="input-group-text social-icon"><i class="fa-solid fa-envelope"></i></span>
                                <input type="email" name="email"
                                    value="<?php echo htmlspecialchars($data['email'] ?? ''); ?>" class="form-control"
                                    placeholder="your.email@example.com" required>
                            </div>
                        </div>
                    </div>

                    <!-- Documents -->
                    <h5 class="form-section-title">Documents</h5>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Resume (PDF)</label>
                            <?php if (!empty($data['resume'])): ?>
                                <div class="mb-2">
                                    <a href="../assets/uploads/<?php echo htmlspecialchars($data['resume']); ?>"
                                        target="_blank" class="file-link">
                                        <i class="fa-solid fa-file-pdf me-2"></i> View Current Resume
                                    </a>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="resume" class="form-control" accept=".pdf">
                            <small class="text-muted">Max 5MB recommended</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">CV (PDF)</label>
                            <?php if (!empty($data['cv'])): ?>
                                <div class="mb-2">
                                    <a href="../assets/uploads/<?php echo htmlspecialchars($data['cv']); ?>" target="_blank"
                                        class="file-link">
                                        <i class="fa-solid fa-file-pdf me-2"></i> View Current CV
                                    </a>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="cv" class="form-control" accept=".pdf">
                            <small class="text-muted">Detailed version (optional)</small>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="mt-5 text-center">
                        <button type="submit" name="update" class="btn btn-primary btn-lg px-5">
                            <i class="fa-solid fa-floppy-disk me-2"></i> Update About Section
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>