<?php
include 'db_connect.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: home.php");
    exit();
}

$paper_id = mysqli_real_escape_string($conn, $_GET['id']);

// 1. Fetch Paper details with Scholar Name
$query = "SELECT research_papers.*, users.full_name 
          FROM research_papers 
          JOIN users ON research_papers.scholar_id = users.id 
          WHERE research_papers.id = '$paper_id' AND research_papers.status = 1";

$result = mysqli_query($conn, $query);
$paper = mysqli_fetch_assoc($result);

// Agar paper approved nahi hai ya ID galat hai
if (!$paper) {
    echo "<div class='container mt-5 text-center'><h3>Paper not found or awaiting approval.</h3><a href='index.php'>Go Back</a></div>";
    exit();
}

// 2. Review submit logic (Using 'user_name' as per your database)
if(isset($_POST['submit_review'])) {
    $name = mysqli_real_escape_string($conn, $_POST['user_name']);
    $msg = mysqli_real_escape_string($conn, $_POST['comment']);
    
    $insert_query = "INSERT INTO reviews (paper_id, user_name, comment) VALUES ('$paper_id', '$name', '$msg')";
    
    if(mysqli_query($conn, $insert_query)) {
        echo "<script>alert('Thank You! Your review has been added.'); window.location.href='view_paper.php?id=$paper_id';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $paper['title']; ?> | Global Sanskrit Forum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --saffron: #FF9933; }
        body { background-color: #f4f7f6; }
        .pdf-viewer-card { border-radius: 15px; border: none; overflow: hidden; }
        .review-box { height: 400px; overflow-y: auto; background: #fff; padding: 15px; border-radius: 10px; }
        .review-item { border-left: 3px solid var(--saffron); padding-left: 10px; margin-bottom: 15px; background: #fdfdfd; padding: 10px; border-radius: 0 5px 5px 0; }
        .btn-saffron { background-color: var(--saffron); color: white; border: none; }
        .btn-saffron:hover { background-color: #e68a00; color: white; }
    </style>
</head>
<body>

<div class="container py-4">
    <a href="index.php" class="btn btn-outline-dark btn-sm mb-4">
        <i class="fas fa-arrow-left"></i> Back to Digital Library
    </a>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm pdf-viewer-card mb-4">
                <div class="card-header bg-white py-3">
                    <h2 class="fw-bold mb-1"><?php echo $paper['title']; ?></h2>
                    <p class="text-muted mb-0">
                        <i class="fas fa-user-graduate text-warning"></i> <strong>Scholar:</strong> <?php echo $paper['full_name']; ?> | 
                        <i class="fas fa-tag text-warning"></i> <strong>Category:</strong> <?php echo $paper['category']; ?>
                    </p>
                </div>
                <div class="card-body p-0">
                    <?php 
    $filename = $paper['file_path']; // Jo database mein save hai
    
    // Check 1: Agar path ke saath save hai (uploads/file.pdf)
    if (file_exists($filename)) {
        $pdf_to_show = $filename;
    } 
    // Check 2: Agar sirf naam save hai (file.pdf)
    elseif (file_exists("uploads/" . $filename)) {
        $pdf_to_show = "uploads/" . $filename;
    } 
    // Check 3: Agar scholar folder ke andar se upload hua tha
    elseif (file_exists("../uploads/" . $filename)) {
        $pdf_to_show = "uploads/" . $filename;
    }
    else {
        $pdf_to_show = ""; // File nahi mili
    }
?>

<?php if ($pdf_to_show): ?>
    <iframe src="<?php echo $pdf_to_show; ?>" width="100%" height="700px" style="border: none;"></iframe>
<?php else: ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i> not found 
        <br><small>Dhoonda gaya path: uploads/<?php echo $filename; ?></small>
    </div>
<?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="fas fa-comments text-warning"></i> Reader Reviews</h5>
                    
                    <div class="review-box border mb-3">
                        <?php
                        $reviews = mysqli_query($conn, "SELECT * FROM reviews WHERE paper_id = '$paper_id' ORDER BY id DESC");
                        if(mysqli_num_rows($reviews) > 0) {
                            while($rev = mysqli_fetch_assoc($reviews)) {
                                ?>
                                <div class="review-item shadow-sm">
                                    <div class="d-flex justify-content-between">
                                        <span class="fw-bold small"><?php echo $rev['user_name']; ?></span>
                                        <span class="text-muted" style="font-size: 0.7rem;">
                                            <?php echo date('d M, Y', strtotime($rev['created_at'])); ?>
                                        </span>
                                    </div>
                                    <p class="small mb-0 mt-1"><?php echo $rev['comment']; ?></p>
                                </div>
                                <?php
                            }
                        } else {
                            echo "<p class='text-center text-muted small mt-5'>No reviews yet. Be the first to review!</p>";
                        }
                        ?>
                    </div>

                    <form method="POST" class="bg-light p-3 rounded">
                        <h6 class="small fw-bold mb-2">Leave your feedback</h6>
                        <input type="text" name="user_name" class="form-control form-control-sm mb-2" placeholder="Your Full Name" required>
                        <textarea name="comment" class="form-control form-control-sm mb-2" rows="3" placeholder="Write your thoughts..." required></textarea>
                        <button name="submit_review" class="btn btn-saffron btn-sm w-100">Post Review</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>