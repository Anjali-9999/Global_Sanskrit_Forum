<?php
session_start();
include 'db_connect.php';

// Security Check
if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit(); }

$user_id = 0;

// Priority 1: Agar URL mein ID di gayi ho (e.g. manage_user_profile.php?id=5)
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $user_id = intval($_GET['id']);
} 
// Priority 2: Agar Search Box se email/naam aaya ho
elseif (isset($_GET['search_user']) && !empty($_GET['search_user'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search_user']);
    $user_res = mysqli_query($conn, "SELECT id FROM users WHERE email = '$search' OR full_name LIKE '%$search%' LIMIT 1");
    if (mysqli_num_rows($user_res) > 0) {
        $user_data = mysqli_fetch_assoc($user_res);
        $user_id = $user_data['id'];
    }
}

// Agar dono tariko se ID nahi mili, toh error dikhao
if ($user_id == 0) {
    echo "<div class='container mt-5'>
            <div class='alert alert-danger shadow-sm border-0'>
                <i class='fas fa-exclamation-triangle me-2'></i> 
                <strong>User not found!</strong> Please search for a user or select one from the directory.
                <br><br>
                <a href='admin_dashboard.php' class='btn btn-dark btn-sm'>Return to Dashboard</a>
            </div>
          </div>";
    exit();
}

// Aage ka SQL Query...
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($user_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Profile: <?php echo $user['full_name']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; font-family: 'Inter', sans-serif; }
        .profile-header { background: linear-gradient(135deg, #1e2229 0%, #444 100%); color: white; border-radius: 15px; padding: 30px; margin-bottom: 30px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .status-badge { font-size: 0.8rem; padding: 5px 12px; border-radius: 20px; }
        .btn-approve { background-color: #28a745; color: white; border-radius: 8px; }
        .btn-reject { background-color: #dc3545; color: white; border-radius: 8px; }
    </style>
</head>
<body>

<div class="container py-5">
    <a href="admin_dashboard.php" class="btn btn-link text-dark mb-3"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

    <div class="profile-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['full_name']); ?>&size=100&background=ff9933&color=fff" class="rounded-circle border border-4 border-white me-4">
            <div>
                <h2 class="mb-1"><?php echo $user['full_name']; ?></h2>
                <p class="mb-0 opacity-75"><i class="fas fa-envelope me-2"></i><?php echo $user['email']; ?></p>
                <span class="badge bg-light text-dark mt-2">Role: <?php echo ucfirst($user['role']); ?></span>
            </div>
        </div>
         <div class="d-grid gap-2 mt-4">
            <button type="button" 
              class="btn btn-outline-danger btn-sm fw-bold" 
              onclick="confirmScholarRemoval(<?php echo $user['id']; ?>, '<?php echo addslashes($user['full_name']); ?>')">
              <i class="fas fa-user-times me-2"></i> Remove Scholar  
            </button>
         </div>
        
         <!-- <div> -->
            <!-- <a href="promote_logic.php?id=<?php echo $user_id; ?>" class="btn btn-warning fw-bold shadow-sm" onclick="return confirm('Promote to Admin?')"> -->
                <!-- <i class="fas fa-user-shield me-2"></i>Make Admin -->
            <!-- </a> -->
        <!-- </div> -->
        
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card p-4 mb-4">
                <h4 class="mb-4 text-primary"><i class="fas fa-file-alt me-2"></i>Research Paper Submissions</h4>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $papers = mysqli_query($conn, "SELECT * FROM research_papers WHERE scholar_id = $user_id ORDER BY id DESC");
                            while($p = mysqli_fetch_assoc($papers)) { ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?php echo $p['title']; ?></div>
                                        <small class="text-muted">Uploaded on: <?php echo date('d M, Y', strtotime($p['created_at'] ?? 'now')); ?></small>
                                    </td>
                                    <td>
                                        <?php if($p['status'] == 1): ?>
                                            <span class="badge bg-success status-badge">Approved</span>
                                        <?php elseif($p['status'] == 2): ?>
                                            <span class="badge bg-danger status-badge" title="<?php echo $p['rejection_reason']; ?>">Rejected</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark status-badge">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="uploads/<?php echo $p['file_path']; ?>" target="_blank" class="btn btn-sm btn-outline-dark me-1"><i class="fas fa-eye"></i> View</a>
                                        
                                        <?php if($p['status'] == 0): ?>
                                            <a href="process_paper.php?action=approve&id=<?php echo $p['id']; ?>&uid=<?php echo $user_id; ?>" class="btn btn-sm btn-approve"><i class="fas fa-check"></i></a>
                                            
                                            <button class="btn btn-sm btn-reject" data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo $p['id']; ?>"><i class="fas fa-times"></i></button>

                                            <div class="modal fade" id="rejectModal<?php echo $p['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <form action="process_paper.php" method="POST" class="modal-content text-start">
                                                        <div class="modal-header"><h5>Reject Paper</h5></div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="paper_id" value="<?php echo $p['id']; ?>">
                                                            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                                                            <input type="hidden" name="action" value="reject">
                                                            <label class="form-label">Reason for Rejection:</label>
                                                            <textarea name="reason" class="form-control" rows="3" placeholder="Explain why the paper was rejected..." required></textarea>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-danger">Confirm Reject</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4">
                <h4 class="mb-4 text-success"><i class="fas fa-award me-2"></i>Issue Certificate</h4>
                <form action="admin_dashboard.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="scholar_id" value="<?php echo $user_id; ?>">
                    <div class="mb-3">
                        <label class="form-label">Certificate Title</label>
                        <input type="text" name="cert_name" class="form-control" placeholder="e.g. Excellence in Veda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select PDF File</label>
                        <input type="file" name="cert_file" class="form-control" accept=".pdf" required>
                    </div>
                    <button type="submit" name="upload_cert" class="btn btn-success w-100 fw-bold py-2">
                        <i class="fas fa-cloud-upload-alt me-2"></i>Upload & Issue
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmScholarRemoval(scholarId, scholarName) {
    // Sanskrit Portal professional warning
    if (confirm("Warning: Are you sure you want to permanently remove '" + scholarName + "'? \n\nThis will delete their profile and all uploaded research papers from the GSF database.")) {
        // Redirect to dashboard with the delete trigger
        window.location.href = 'admin_dashboard.php?delete_scholar=' + scholarId;
    }
}
</script>
</body>
</html>