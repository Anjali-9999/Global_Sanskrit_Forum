<?php
session_start();
include 'db_connect.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}

$paper_id = $_GET['paper_id'];
$user_id = $_SESSION['user_id'];

// Database se details fetch karein (Sirf approved papers ke liye)
$query = "SELECT rp.title, rp.category, rp.submitted_at, u.full_name 
          FROM research_papers rp 
          JOIN users u ON rp.scholar_id = u.id 
          WHERE rp.id = '$paper_id' AND rp.scholar_id = '$user_id' AND rp.status = 1";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Certificate not found or paper not yet approved.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate - <?php echo $data['full_name']; ?></title>
    <style>
        body { font-family: 'Georgia', serif; background: #f0f0f0; display: flex; justify-content: center; padding: 50px; }
        .certificate-container {
            width: 800px; height: 550px; padding: 40px; border: 15px solid #FF9933; 
            background: white; position: relative; text-align: center; box-shadow: 0 0 20px rgba(0,0,0,0.2);
        }
        .certificate-container::after {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            border: 5px solid #1a1a2e; margin: 5px;
        }
        .header { color: #1a1a2e; font-size: 40px; margin-bottom: 10px; font-weight: bold; }
        .sub-header { font-size: 20px; font-style: italic; color: #555; }
        .content { margin-top: 40px; font-size: 22px; line-height: 1.6; }
        .scholar-name { font-size: 30px; font-weight: bold; color: #FF9933; border-bottom: 2px solid #ccc; display: inline-block; margin: 10px 0; }
        .paper-title { font-weight: bold; color: #1a1a2e; }
        .footer { margin-top: 50px; display: flex; justify-content: space-between; padding: 0 50px; }
        .sig-block { border-top: 2px solid #333; width: 150px; padding-top: 5px; font-size: 14px; }
        .watermark { position: absolute; top: 35%; left: 30%; font-size: 100px; color: rgba(255, 153, 51, 0.1); transform: rotate(-30deg); z-index: 0; pointer-events: none; }
        
        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
            .certificate-container { box-shadow: none; border: 10px solid #FF9933; }
        }
    </style>
</head>
<body>

<div class="no-print" style="position: fixed; top: 20px; right: 20px;">
    <button onclick="window.print()" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;">
        Download as PDF / Print
    </button>
</div>

<div class="certificate-container">
    <div class="watermark">GSF</div>
    <div class="header">GLOBAL SANSKRIT FORUM</div>
    <div class="sub-header">Certificate of Scholarly Achievement</div>

    <div class="content">
        This is to certify that <br>
        <span class="scholar-name"><?php echo $data['full_name']; ?></span> <br>
        has successfully submitted and presented the research titled: <br>
        <span class="paper-title">"<?php echo $data['title']; ?>"</span> <br>
        under the category of <strong><?php echo $data['category']; ?></strong>.
    </div>

    <div class="footer">
        <div class="sig-block">
            <strong>Admin</strong><br>Verification Officer
        </div>
        <div class="sig-block">
            <strong>Date</strong><br><?php echo date('d-m-Y'); ?>
        </div>
    </div>
</div>

</body>
</html>