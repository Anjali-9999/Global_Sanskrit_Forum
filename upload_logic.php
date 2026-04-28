<?php
session_start();
include 'db_connect.php';

// 1. Session Check (Scholar login hai ya nahi)
if (!isset($_SESSION['user_id'])) {
    header("Location: scholar_login.php");
    exit();
}

if (isset($_POST['submit_paper'])) {
    $scholar_id = $_SESSION['user_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    // 2. File Configuration
    $file_name = $_FILES['paper_file']['name'];
    $file_tmp = $_FILES['paper_file']['tmp_name'];
    $file_size = $_FILES['paper_file']['size']; 
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // Upload folder check
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Unique filename
    $new_file_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $file_name);
    $target_path = $target_dir . $new_file_name;

    // 3. Validations
    $allowed_ext = array("pdf");
    $max_size = 5 * 1024 * 1024; // 5MB Limit

    if (!in_array($file_ext, $allowed_ext)) {
        echo "<script>alert('Error: Only PDF files are allowed.'); window.location='scholar_dashboard.php';</script>";
        exit();
    }

    if ($file_size > $max_size) {
        echo "<script>alert('Error: File size must be less than 5MB.'); window.location='scholar_dashboard.php';</script>";
        exit();
    }

    // 4. Plagiarism Logic (Simulation)
    $is_plagiarized = false; 

    if (move_uploaded_file($file_tmp, $target_path)) {
        // 5. Database Entry (status 0 = Pending)
        $sql = "INSERT INTO research_papers (scholar_id, title, category, file_path, status, rejection_reason) 
                VALUES ('$scholar_id', '$title', '$category', '$target_path', 0, NULL)";

        if (mysqli_query($conn, $sql)) {
            
            // --- Notification Logic for Admin ---
            // Hum Admin (user_id = 0) ko notify kar rahe hain
            $admin_msg = "New Paper Submitted: '$title' by Scholar (ID: $scholar_id)";
            mysqli_query($conn, "INSERT INTO notifications (user_id, message, type) 
                                 VALUES (0, '$admin_msg', 'upload')");
            // --- End Notification Logic ---

            echo "<script>
                alert('Success! Your paper has been uploaded and sent for Admin review.');
                window.location='scholar_dashboard.php';
            </script>";
        } else {
            echo "Database Error: " . mysqli_error($conn);
        }
    } else {
        echo "Error: Upload directory permissions are not set correctly.";
    }
}
?>