<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Books - Global Sanskrit Forum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --saffron: #FF9933; --dark-blue: #1a1a2e; --light-gold: #fcf4e8; }
        body { background-color: var(--light-gold); background-image: url('https://www.transparenttextures.com/patterns/parchment.png'); }
        
        .page-header { background: var(--dark-blue); color: white; padding: 60px 0; clip-path: polygon(0 0, 100% 0, 100% 85%, 0% 100%); }
        
        .book-card { 
            border: none; border-radius: 15px; overflow: hidden; 
            transition: 0.3s; border-top: 5px solid var(--saffron);
            background: rgba(255, 255, 255, 0.9);
        }
        .book-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .download-btn { background: var(--saffron); color: white; border: none; font-weight: 600; }
        .download-btn:hover { background: #e68a00; color: white; }
    </style>
</head>
<body>

<div class="page-header text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Library: Books</h1>
        <p class="lead">Explore the vast collection of Sanskrit literature and scriptures.</p>
        <a href="index.php" class="btn btn-outline-light btn-sm mt-2"><i class="fas fa-arrow-left"></i> Back to Home</a>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM books ORDER BY uploaded_at DESC");
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) { ?>
            <div class="col-md-4">
                <div class="card h-100 book-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-book-open fa-3x text-warning mb-3"></i>
                        <h5 class="fw-bold"><?php echo $row['title']; ?></h5>
                        <p class="text-muted">Author: <?php echo $row['author']; ?></p>
                        <hr>
                        <a href="uploads/books/<?php echo $row['file_path']; ?>" class="btn download-btn w-100" download>
                            <i class="fas fa-file-pdf me-2"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>
        <?php } } else { echo "<div class='text-center'><h3>No books available yet.</h3></div>"; } ?>
    </div>
</div>

</body>
</html>