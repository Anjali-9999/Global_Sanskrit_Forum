<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db_connect.php';

// Security Check: Agar role 'admin' nahi hai toh access mana karein
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Debugging ke liye: echo "Role is: " . $_SESSION['role']; 
    die("Unauthorized Access! Please login as Admin.");
}

// 1. REJECTION HANDLE KARNA
if (isset($_POST['submit_rejection'])) {
    $id = mysqli_real_escape_string($conn, $_POST['paper_id']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    $status = 2; // Rejected

    $sql = "UPDATE research_papers SET status = '$status', rejection_reason = '$reason' WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: admin_dashboard.php?msg=rejected");
        exit();
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}

// 2. APPROVAL HANDLE KARNA
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);

    $sql = "UPDATE research_papers SET status = '$status', rejection_reason = NULL WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: admin_dashboard.php?msg=approved");
        exit();
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>