<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

// Delete message logic
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id=$id");
    header("Location: manage_messages.php");
}

// Fetch all messages
$messages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Contact Messages | Admin Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            color: #e2e8f0;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .container {
            max-width: 1200px;
        }

        .page-header {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }

        .table {
            background: rgba(30, 41, 59, 0.85);
            border-radius: 0.75rem;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.08);
        }

        .table th {
            background: rgba(15, 23, 42, 0.9);
            color: #94a3b8;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .table td {
            vertical-align: middle;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .table tbody tr {
            transition: all 0.25s ease;
        }

        .table tbody tr:hover {
            background: rgba(59, 130, 246, 0.12);
            transform: translateY(-1px);
        }

        .message-cell {
            max-width: 400px;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .btn-back {
            background: rgba(100, 116, 139, 0.7);
            border: none;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background: rgba(100, 116, 139, 1);
            transform: translateY(-2px);
        }

        .btn-delete {
            transition: all 0.3s;
        }

        .btn-delete:hover {
            transform: scale(1.08);
            box-shadow: 0 6px 15px rgba(239, 68, 68, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 1rem;
            color: #94a3b8;
        }

        .empty-icon {
            font-size: 4rem;
            color: rgba(148, 163, 184, 0.4);
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="mb-1 fw-bold">
                <i class="fa-solid fa-envelope me-3 text-primary"></i>
                Contact Messages
            </h2>
            <small class="text-muted">All incoming messages from your portfolio contact form</small>
        </div>
        <a href="dashboard.php" class="btn btn-back text-white px-4">
            <i class="fa-solid fa-arrow-left me-2"></i> Back to Dashboard
        </a>
    </div>

    <?php if (mysqli_num_rows($messages) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Received</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($messages)):
                    ?>
                        <tr>
                            <td class="fw-medium"><?php echo $i++; ?></td>
                            <td class="fw-medium"><?php echo htmlspecialchars($row['name']); ?></td>
                            <td>
                                <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>" class="text-info text-decoration-none">
                                    <?php echo htmlspecialchars($row['email']); ?>
                                </a>
                            </td>
                            <td class="message-cell text-muted">
                                <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <?php echo date('d M Y', strtotime($row['created_at'])); ?><br>
                                    <?php echo date('h:i A', strtotime($row['created_at'])); ?>
                                </small>
                            </td>
                            <td>
                                <a href="?delete=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger btn-sm btn-delete"
                                   onclick="return confirm('Are you sure you want to delete this message? This action cannot be undone.')">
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
            <i class="fa-solid fa-inbox empty-icon"></i>
            <h4 class="text-muted mb-2">No messages yet</h4>
            <p class="text-muted">When someone sends you a message through the contact form, it will appear here.</p>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>