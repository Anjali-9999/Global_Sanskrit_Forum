<?php
session_start(); // Ensure session is started
include 'db_connect.php';
include 'lang.php';

// Check karein ki kya user login hai
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'scholar') {
    header("Location: scholar_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];

// 1. Stats Query
$stats_query = mysqli_query($conn, "SELECT 
    COUNT(*) as total, 
    SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as approved,
    SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as pending 
    FROM research_papers WHERE scholar_id = '$user_id'");
$stats = mysqli_fetch_assoc($stats_query);

// --- NEW FEATURE: Filter Logic ---
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$query_condition = "WHERE scholar_id = '$user_id'";

if ($filter == 'approved') {
    $query_condition .= " AND status = 1";
    $display_title = "Approved Papers";
} elseif ($filter == 'pending') {
    $query_condition .= " AND status = 0";
    $display_title = "Pending Review";
} else {
    $display_title = "All Submissions";
}
// ---------------------------------

// 2. Certificate Notification Check (Ab hum Approved papers ko hi Certificate maangege)
$new_cert_res = mysqli_query($conn, "SELECT * FROM research_papers WHERE scholar_id = '$user_id' AND status = 1");
$total_certs = mysqli_num_rows($new_cert_res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Scholar Dashboard | GSF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --saffron: #FF9933; --deep-blue: #1a1a2e; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background: var(--deep-blue); min-height: 100vh; color: white; padding-top: 20px; }
        .nav-link { color: rgba(255,255,255,0.7); margin-bottom: 10px; border-radius: 5px; }
        .nav-link:hover, .nav-link.active { background: var(--saffron); color: white; }
        .stat-card { border: none; border-left: 5px solid var(--saffron); border-radius: 10px; transition: 0.3s; cursor: pointer; text-decoration: none !important; display: block; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .welcome-banner { background: linear-gradient(135deg, var(--deep-blue), #16213e); color: white; padding: 30px; border-radius: 15px; margin-bottom: 30px; }
        .cert-badge { position: absolute; top: -5px; right: -5px; padding: 3px 6px; font-size: 10px; }
        /* Active Filter Style */
        .filter-active { border: 2px solid var(--saffron) !important; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar d-none d-md-block">
            <h4 class="text-center fw-bold mb-4 text-warning">GSF Portal</h4>
            <div class="px-3 mb-4">
                <div class="btn-group w-100">
                    <button type="button" class="btn btn-outline-warning btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fas fa-language me-1"></i> Language
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="?lang=sa">संस्कृतम्</a></li>
                        <li><a class="dropdown-item" href="?lang=hi">हिन्दी</a></li>
                        <li><a class="dropdown-item" href="?lang=en">English</a></li>
                    </ul>
                </div>
            </div>
            <ul class="nav flex-column px-3">
                <li class="nav-item"><a class="nav-link active" href="scholar_dashboard.php"><i class="fas fa-home me-2"></i> <?php echo $text['dashboard']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#upload"><i class="fas fa-upload me-2"></i> <?php echo $text['submit_paper']; ?></a></li>
                <li class="nav-item">
                    <a class="nav-link position-relative" href="#my-certificates">
                        <i class="fas fa-certificate me-2"></i> My Certificates
                        <?php if($total_certs > 0): ?>
                            <span class="badge rounded-pill bg-danger cert-badge"><?php echo $total_certs; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="scholar_profile.php"><i class="fas fa-user-cog me-2"></i> My Profile</a>
                </li>
                <li class="nav-item mt-5"><a class="nav-link text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
            </ul>
        </div>

        <div class="col-md-10 p-4">
            <?php if ($total_certs > 0): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-medal me-2"></i> <strong>Congratulations!</strong> You have received <strong><?php echo $total_certs; ?></strong> certificate(s). Scroll down to view them.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <div class="welcome-banner shadow">
                <h2><?php echo $text['namaste']; ?>, <?php echo $full_name; ?>!</h2>
                <p>Welcome to the Global Sanskrit Forum. Your research contributes to the preservation of ancient wisdom.</p>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <a href="?filter=all" class="card stat-card p-3 mb-3 shadow-sm <?php echo ($filter == 'all') ? 'filter-active' : ''; ?>">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-dark">
                                <p class="text-muted mb-0">Total Submissions</p>
                                <h3 class="fw-bold mb-0"><?php echo $stats['total']; ?></h3>
                            </div>
                            <i class="fas fa-book-open fa-2x text-warning"></i>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="?filter=approved" class="card stat-card p-3 mb-3 shadow-sm <?php echo ($filter == 'approved') ? 'filter-active' : ''; ?>" style="border-left: 5px solid #28a745;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-dark">
                                <p class="text-muted mb-0">Approved Papers</p>
                                <h3 class="fw-bold mb-0"><?php echo $stats['approved'] ?? 0; ?></h3>
                            </div>
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="?filter=pending" class="card stat-card p-3 mb-3 shadow-sm <?php echo ($filter == 'pending') ? 'filter-active' : ''; ?>" style="border-left: 5px solid #ffc107;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-dark">
                                <p class="text-muted mb-0">Pending Review</p>
                                <h3 class="fw-bold mb-0"><?php echo $stats['pending'] ?? 0; ?></h3>
                            </div>
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </a>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4 mb-4" id="my-certificates">
                <h5 class="fw-bold mb-3"><i class="fas fa-award me-2 text-warning"></i>My Certificates</h5>
                <div class="row g-3">
                    <?php
                    // approved papers hi certificates hain
                    if(mysqli_num_rows($new_cert_res) > 0){
                        mysqli_data_seek($new_cert_res, 0); // reset pointer
                        while($cert = mysqli_fetch_assoc($new_cert_res)){
                    ?>
                        <div class="col-md-4">
                            <div class="p-3 border rounded bg-white shadow-sm h-100 text-center">
                                <i class="fas fa-certificate fa-3x text-warning mb-2"></i>
                                <h6 class="fw-bold text-dark mb-1">Participation Certificate</h6>
                                <p class="small text-muted mb-3"><?php echo $cert['title']; ?></p>
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="generate_certificate.php?paper_id=<?php echo $cert['id']; ?>" target="_blank" class="btn btn-sm btn-success w-100">Download Certificate</a>
                                </div>
                            </div>
                        </div>
                    <?php
                        }
                    } else {
                        echo "<div class='col-12 text-center py-4 text-muted border rounded bg-light'>No certificates issued yet. Papers must be approved first.</div>";
                    }
                    ?>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4 mb-4" id="upload">
                <h5 class="fw-bold mb-3"><i class="fas fa-file-upload me-2 text-warning"></i><?php echo $text['submit_paper']; ?></h5>
                <form action="upload_logic.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-5 mb-3">
                            <input type="text" name="title" class="form-control" placeholder="Research Title" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <select name="category" class="form-select" required>
                                <option value="">Select Category</option>
                                <option value="Veda">Veda</option>
                                <option value="Vyakarana">Vyakarana</option>
                                <option value="Sahitya">Sahitya</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="file" name="paper_file" class="form-control" accept=".pdf" required>
                        </div>
                    </div>
                    <button type="submit" name="submit_paper" class="btn btn-warning fw-bold px-4"><?php echo $text['submit_paper']; ?></button>
                </form>
            </div>

            <div class="card border-0 shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">My Submissions: <span class="text-primary"><?php echo $display_title; ?></span></h5>
                    <?php if($filter != 'all'): ?>
                        <a href="?filter=all" class="btn btn-sm btn-outline-secondary">Show All</a>
                    <?php endif; ?>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th><?php echo $text['title']; ?></th>
                                <th><?php echo $text['category']; ?></th>
                                <th><?php echo $text['status']; ?></th>
                                <th><?php echo $text['action']; ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $papers = mysqli_query($conn, "SELECT * FROM research_papers $query_condition ORDER BY id DESC");
                            if(mysqli_num_rows($papers) > 0){
                                while($row = mysqli_fetch_assoc($papers)){
                                    $status_badge = ($row['status'] == 1) ? 'bg-success' : (($row['status'] == 2) ? 'bg-danger' : 'bg-warning text-dark');
                                    $status_text = ($row['status'] == 1) ? 'Approved' : (($row['status'] == 2) ? 'Rejected' : 'Pending');
                            ?>
                                <tr>
                                    <td><strong><?php echo $row['title']; ?></strong></td>
                                    <td><?php echo $row['category']; ?></td>
                                    <td>
                                        <span class="badge <?php echo $status_badge; ?>">
                                            <?php echo $status_text; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="<?php echo $row['file_path']; ?>" class="btn btn-sm btn-outline-primary" target="_blank">View PDF</a>
                                            <a href="view_reviews.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info text-white">
                                                <i class="fas fa-comments"></i> Feedback
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center text-muted py-4'>No papers found in this category.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>