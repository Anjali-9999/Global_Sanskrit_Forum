<?php
session_start();
include 'db_connect.php';

$res = mysqli_query($conn, "SELECT p.*, u.full_name FROM research_papers p JOIN users u ON p.scholar_id = u.id ORDER BY p.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Research Repository | GSF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; }
        .paper-card { background: white; border-radius: 12px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .status-pill { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .bg-pending { background: #fff3cd; color: #856404; }
        .bg-approved { background: #d4edda; color: #155724; }
        .bg-rejected { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold"><i class="fas fa-archive text-success me-2"></i>Research Repository</h2>
        <a href="admin_dashboard.php" class="btn btn-dark px-4"><i class="fas fa-home me-2"></i>Dashboard</a>
    </div>

    <div class="card paper-card p-4">
        <div class="table-responsive">
            <table class="table table-borderless align-middle">
                <thead class="border-bottom">
                    <tr>
                        <th>Scholar & Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Reviewer Feedback</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = mysqli_fetch_assoc($res)): 
                        $status_label = ($p['status']==1) ? 'Approved' : (($p['status']==2) ? 'Rejected' : 'Pending');
                        $status_class = ($p['status']==1) ? 'bg-approved' : (($p['status']==2) ? 'bg-rejected' : 'bg-pending');
                    ?>
                    <tr class="border-bottom">
                        <td style="max-width: 300px;">
                            <div class="fw-bold text-dark"><?php echo $p['title']; ?></div>
                            <small class="text-muted">By: <?php echo $p['full_name']; ?></small>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?php echo $p['category']; ?></span></td>
                        <td><span class="status-pill <?php echo $status_class; ?>"><?php echo $status_label; ?></span></td>
                        <td>
                            <small class="text-muted italic">
                                <?php echo $p['rejection_reason'] ?: '<span class="opacity-50">No feedback yet</span>'; ?>
                            </small>
                        </td>
                        <td>
                            <a href="<?php echo $p['file_path']; ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill">
                                <i class="fas fa-eye me-1"></i> View
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>