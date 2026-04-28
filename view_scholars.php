<?php
session_start();
include 'db_connect.php';

// Admin Security Check
if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit(); }

$res = mysqli_query($conn, "SELECT * FROM users WHERE role='scholar' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Scholar Directory | GSF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; font-family: 'Inter', sans-serif; }
        .glass-card { background: white; border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .avatar { width: 40px; height: 40px; border-radius: 50%; background: #eee; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #ff9933; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-users text-primary me-2"></i>Scholar Directory</h2>
        <a href="admin_dashboard.php" class="btn btn-outline-dark rounded-pill px-4"><i class="fas fa-arrow-left me-2"></i>Dashboard</a>
    </div>

    <div class="card glass-card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Scholar</th>
                        <th>Email ID</th>
                        <th>Joined On</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($s = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3"><?php echo strtoupper(substr($s['full_name'], 0, 1)); ?></div>
                                <div>
                                    <div class="fw-bold"><?php echo $s['full_name']; ?></div>
                                    <small class="text-muted">ID: #GSF-<?php echo $s['id']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td><?php echo $s['email']; ?></td>
                        <td><span class="text-muted small"><?php echo date('M d, Y', strtotime($s['created_at'] ?? 'now')); ?></span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light text-danger border" onclick="confirmDelete(<?php echo $s['id']; ?>)">
                                <i class="fas fa-user-minus"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    if(confirm("Are you sure you want to remove this scholar? All their papers will remain in the database.")) {
        window.location.href = "admin_dashboard.php?delete_scholar=" + id;
    }
}
</script>
</body>
</html>