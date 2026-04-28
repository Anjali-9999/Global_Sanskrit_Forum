<?php
include 'db_connect.php';

// --- REJECT LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'reject') {
    $pid = intval($_POST['paper_id']);
    $uid = intval($_POST['user_id']); // Scholar ki ID
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    
    // Status 2 means Rejected
    if(mysqli_query($conn, "UPDATE research_papers SET status = 2, rejection_reason = '$reason' WHERE id = $pid")) {
        
        // Notification for Rejection
        $notif_msg = "Your research paper was rejected. Reason: " . $reason;
        mysqli_query($conn, "INSERT INTO notifications (user_id, message, type) VALUES ('$uid', '$notif_msg', 'rejection')");
        
        header("Location: manage_user_profile.php?id=$uid&msg=Rejected");
    }
}

// --- APPROVE LOGIC ---
if (isset($_GET['action']) && $_GET['action'] == 'approve') {
    $pid = intval($_GET['id']);
    $uid = intval($_GET['uid']); // Scholar ki ID
    
    // Status 1 means Approved
    if(mysqli_query($conn, "UPDATE research_papers SET status = 1 WHERE id = $pid")) {
        
        // Notification for Approval
        $notif_msg = "Great news! Your research paper has been approved and is now live on the forum.";
        mysqli_query($conn, "INSERT INTO notifications (user_id, message, type) VALUES ('$uid', '$notif_msg', 'approval')");
        
        header("Location: manage_user_profile.php?id=$uid&msg=Approved");
    }
}
?>