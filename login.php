<?php
session_start();
include 'db.php';

// Login logic
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['admin'] = $user['username'];
        header("Location: admin/dashboard.php");
        exit();
    } else {
        $error = "Invalid Credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Portfolio Control Panel</title>
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            --card-bg: rgba(30, 41, 59, 0.78);
            --primary: #0d6efd;
            --primary-hover: #0b5ed7;
            --text: #e2e8f0;
            --muted: #94a3b8;
        }

        body {
            min-height: 100vh;
            background: var(--bg-gradient);
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            padding: 2.5rem 2rem;
        }

        .login-card {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1.25rem;
            box-shadow: 0 20px 70px rgba(0, 0, 0, 0.55);
            overflow: hidden;
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .login-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.6);
        }

        .header-section {
            background: rgba(13, 110, 253, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            padding: 2.25rem 2rem 1.75rem;
            text-align: center;
        }

        .admin-icon {
            font-size: 3.5rem;
            color: var(--primary);
            margin-bottom: 1.2rem;
        }

        h3 {
            font-weight: 700;
            letter-spacing: -0.4px;
            margin-bottom: 0.4rem;
        }

        .form-label {
            font-weight: 500;
            color: #cbd5e1;
            margin-bottom: 0.45rem;
        }

        .form-control,
        .input-group-text {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: white;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.22);
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.38);
        }

        .input-group-text {
            border-right: none;
            color: var(--muted);
        }

        .btn-login {
            background: var(--primary);
            border: none;
            border-radius: 0.75rem;
            padding: 0.9rem;
            font-weight: 600;
            letter-spacing: 0.4px;
            transition: all 0.35s ease;
        }

        .btn-login:hover,
        .btn-login:focus {
            background: var(--primary-hover);
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(13, 110, 253, 0.45);
        }

        .alert {
            border-radius: 0.75rem;
            border: none;
            background: rgba(220, 53, 69, 0.18);
            color: #fecdd3;
        }

        .extra-links {
            color: var(--muted);
            font-size: 0.9rem;
        }

        .extra-links a {
            color: var(--primary);
            text-decoration: none;
            transition: color 0.3s;
        }

        .extra-links a:hover {
            color: #60a5fa;
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .login-box {
                padding: 1.5rem 1rem;
            }
            .login-card {
                border-radius: 1rem;
            }
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="login-card">
        <div class="header-section">
            <i class="fa-solid fa-user-shield admin-icon"></i>
            <h3>Admin Access</h3>
            <p class="text-muted mb-0">Portfolio Management Panel</p>
        </div>

        <div class="p-4 p-md-5">
            <?php if(isset($error)): ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-3 fs-4"></i>
                    <div><?php echo htmlspecialchars($error); ?></div>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control" id="username" name="username" placeholder="admin" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" name="login" class="btn btn-login w-100 btn-lg">
                    <i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Login to Dashboard
                </button>

            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS (for better alert handling if needed later) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>