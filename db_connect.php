
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gsf_db";

// Connection establish
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database Connection failed: " . mysqli_connect_error());
}

// 1. Total Submissions (Saare papers chahe approve hon ya pending)
$total_q = mysqli_query($conn, "SELECT COUNT(*) as count FROM research_papers");
$total_count = mysqli_fetch_assoc($total_q)['count'];

// 2. Approved Papers (Jinka status 1 hai)
$approved_q = mysqli_query($conn, "SELECT COUNT(*) as count FROM research_papers WHERE status = 1");
$approved_count = mysqli_fetch_assoc($approved_q)['count'];

// 3. Pending Review (Jinka status 0 hai)
$pending_q = mysqli_query($conn, "SELECT COUNT(*) as count FROM research_papers WHERE status = 0");
$pending_count = mysqli_fetch_assoc($pending_q)['count'];


// Charset set karein (Sanskrit/Hindi support ke liye)
mysqli_set_charset($conn, "utf8mb4");

// --- AUTO-CLEANUP LOGIC ---
// Sirf 24 ghante se purane events delete karein, taaki live events safe rahein
$current_time = date('Y-m-d H:i:s');
$cleanup_time = date('Y-m-d H:i:s', strtotime('-24 hours')); 

$delete_query = "DELETE FROM events WHERE event_date < '$cleanup_time'";
mysqli_query($conn, $delete_query);
?>