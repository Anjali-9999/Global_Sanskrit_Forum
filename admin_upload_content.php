<?php 
include 'db_connect.php';


// Security Check: Sirf admin hi access kar sake (Assuming role check)
// if($_SESSION['role'] != 'admin') { header("Location: index.php"); exit(); }

if(isset($_POST['upload_btn'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author_name']);
    $category = $_POST['category']; // books ya journals
    
    $filename = $_FILES['pdf_file']['name'];
    $tempname = $_FILES['pdf_file']['tmp_name'];
    $folder = "uploads/" . $category . "/" . $filename;

    if(move_uploaded_file($tempname, $folder)) {
        // Table select karein category ke basis par
        $table = ($category == 'books') ? 'books' : 'journals';
        
        $sql = "INSERT INTO $table (title, author, file_path) VALUES ('$title', '$author', '$filename')";
        
        if(mysqli_query($conn, $sql)) {
            echo "<script>alert('Upload Successful!');</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Failed to upload file.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Upload Publication</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .upload-card { max-width: 500px; margin: 50px auto; border-radius: 15px; border-top: 5px solid #FF9933; }
    </style>
</head>
<body>

<div class="container">
    <div class="card upload-card shadow">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Upload Publication</h3>
            <form action="" method="POST" enctype="multipart/form-data">
                
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required placeholder="Enter Book/Journal Title">
                </div>

                <div class="mb-3">
                    <label class="form-label">Author / Publisher Name</label>
                    <input type="text" name="author_name" class="form-control" required placeholder="Name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="books">Book</option>
                        <option value="journals">Journal</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Select PDF File</label>
                    <input type="file" name="pdf_file" class="form-control" accept=".pdf" required>
                </div>

                <button type="submit" name="upload_btn" class="btn btn-dark w-100">Upload Now</button>
                <a href="admin_dashboard.php" class="btn btn-link w-100 text-muted mt-2">Back to Dashboard</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>