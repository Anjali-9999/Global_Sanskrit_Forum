<?php
include 'db_connect.php';
//session_start();

if(!isset($_SESSION['user_id'])) { header("Location: scholar_login.php"); exit(); }

$paper_id = $_GET['id'];
$scholar_id = $_SESSION['user_id'];

// Suraksha ke liye: Check karein ki ye paper isi scholar ka hai ya nahi
$check_paper = mysqli_query($conn, "SELECT title FROM research_papers WHERE id = '$paper_id' AND scholar_id = '$scholar_id'");
$paper_data = mysqli_fetch_assoc($check_paper);

if(!$paper_data) {
    echo "Access Denied! Aap sirf apne papers ke reviews dekh sakte hain.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Feedback - <?php echo $paper_data['title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white d-flex justify-content-between">
            <h5 class="mb-0">Feedback for: <?php echo $paper_data['title']; ?></h5>
            <a href="scholar_dashboard.php" class="btn btn-sm btn-outline-light">Back</a>
        </div>
        <div class="card-body">
            <?php
            $reviews = mysqli_query($conn, "SELECT * FROM reviews WHERE paper_id = '$paper_id' ORDER BY id DESC");
            
            if(mysqli_num_rows($reviews) > 0) {
                while($rev = mysqli_fetch_assoc($reviews)) {
                    echo "<div class='alert alert-secondary border-0 shadow-sm mb-3'>
                            <div class='d-flex justify-content-between'>
                                <strong><i class='fas fa-user text-warning'></i> {$rev['user_name']}</strong>
                                <small class='text-muted'>".date('d M, Y', strtotime($rev['created_at']))."</small>
                            </div>
                            <p class='mt-2 mb-0 italic'>\"{$rev['comment']}\"</p>
                          </div>";
                }
            } else {
                echo "<div class='text-center py-4'>
                        <img src='https://cdn-icons-png.flaticon.com/512/1376/1376786.png' width='100' class='mb-3' style='opacity:0.5;'>
                        <p class='text-muted'>No Feedback.</p>
                      </div>";
            }
            ?>
        </div>
    </div>
</div>
</body>
</html>