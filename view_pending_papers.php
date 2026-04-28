<?php
session_start();
include 'db_connect.php';

// 1. Admin Security Check
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// 2. Logic for Approve/Reject
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == 'approve') {
        mysqli_query($conn, "UPDATE research_papers SET status = 1, rejection_reason = NULL WHERE id = $id");
        header("Location: view_pending_papers.php?msg=Approved");
    } 
    elseif ($action == 'reject' && isset($_GET['reason'])) {
        $reason = mysqli_real_escape_string($conn, $_GET['reason']);
        mysqli_query($conn, "UPDATE research_papers SET status = 2, rejection_reason = '$reason' WHERE id = $id");
        header("Location: view_pending_papers.php?msg=Rejected");
    }
}

// Fetch only Pending Papers (status = 0)
$pending_res = mysqli_query($conn, "SELECT p.*, u.full_name FROM research_papers p JOIN users u ON p.scholar_id = u.id WHERE p.status = 0 ORDER BY p.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pending Reviews | GSF Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; padding: 20px; }
        .table-card { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .btn-approve { background-color: #28a745; color: white; }
        .btn-reject { background-color: #dc3545; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-clock text-warning"></i> Pending Research Papers</h2>
        <a href="admin_dashboard.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-info alert-dismissible fade show"><?php echo $_GET['msg']; ?> successfully updated!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Scholar Name</th>
                        <th>Paper Title</th>
                        <th>Category</th>
                        <th>File</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($pending_res) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($pending_res)): ?>
                        <tr>
                            <td><strong><?php echo $row['full_name']; ?></strong></td>
                            <td><?php echo $row['title']; ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo $row['category']; ?></span></td>
                            <td><a href="<?php echo $row['file_path']; ?>" target="_blank" class="btn btn-link btn-sm text-primary"><i class="fas fa-file-pdf"></i> View PDF</a></td>
                            <td class="text-center">
                                <a href="view_pending_papers.php?action=approve&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-approve me-2" onclick="return confirm('Are you sure you want to approve this paper?')">
                                    <i class="fas fa-check"></i> Approve
                                </a>
                                <button onclick="rejectPaper(<?php echo $row['id']; ?>)" class="btn btn-sm btn-reject">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No pending papers found. All caught up!</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function rejectPaper(id) {
    // JavaScript prompt se Admin reason input karega
    let reason = prompt("Please enter the reason for rejection (This will be shown to the Scholar):");
    
    if (reason != null && reason != "") {
        // Agar reason diya hai, toh page ko redirect karein action ke saath
        window.location.href = "view_pending_papers.php?action=reject&id=" + id + "&reason=" + encodeURIComponent(reason);
    } else if (reason === "") {
        alert("Rejection reason is required!");
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>