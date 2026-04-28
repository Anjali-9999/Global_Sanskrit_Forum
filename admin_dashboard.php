<?php
session_start();
include 'db_connect.php';

// 1. Security Check
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// --- LOGIC SECTION ---
if (isset($_GET['delete_scholar'])) {
    $sid = intval($_GET['delete_scholar']);
    mysqli_query($conn, "DELETE FROM users WHERE id=$sid AND role='scholar'");
    header("Location: admin_dashboard.php?msg=Scholar Removed");
    exit();
}

// ----add event section----
if (isset($_POST['add_event'])) {
    // Data ko clean karein
    $et = mysqli_real_escape_string($conn, $_POST['event_title']);
    $ed = $_POST['event_date']; // Format: YYYY-MM-DD HH:MM
    $ml = mysqli_real_escape_string($conn, $_POST['meet_link']);
    
// Check field is not empty
if(!empty($et) && !empty($ed) && !empty($ml)) {
        $insert_query = "INSERT INTO events (title, event_date, meet_link) VALUES ('$et', '$ed', '$ml')";
        
        if (mysqli_query($conn, $insert_query)) {
            // Success Message
            echo "<script>alert('Shastrartha Published Successfully!'); window.location='admin_dashboard.php';</script>";
        } else {
            // Agar database mein koi galti hui toh yahan dikhegi
            echo "<script>alert('Database Error: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Please fill all fields!');</script>";
    }
}
// Delete Event Logic
if (isset($_GET['delete_event'])) {
    $event_id = intval($_GET['delete_event']);
    $delete_q = "DELETE FROM events WHERE id = $event_id";
    
    if (mysqli_query($conn, $delete_q)) {
        echo "<script>alert('Event Removed Successfully!'); window.location='admin_dashboard.php';</script> ";
    } else {
        echo "<script>alert('Error deleting event: " . mysqli_error($conn) . "');</script>";
    }
}

// Certificate logic
if (isset($_POST['upload_cert'])) {
    $scholar_id = $_POST['scholar_id'];
    $cert_name = mysqli_real_escape_string($conn, $_POST['cert_name']);
    $target_dir = "assets/certificates/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $file_name = time() . "_" . basename($_FILES["cert_file"]["name"]);
    $target_file = $target_dir . $file_name;
    if (move_uploaded_file($_FILES["cert_file"]["tmp_name"], $target_file)) {
        mysqli_query($conn, "INSERT INTO certificates (scholar_id, certificate_name, file_path) VALUES ('$scholar_id', '$cert_name', '$target_file')");
    }
}

// Fetch Stats
$total_scholars = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='scholar'"))['total'];
$total_papers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM research_papers"))['total'];
$pending_papers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM research_papers WHERE status=0"))['total'];

// Scholar list for dropdown
$s_result = mysqli_query($conn, "SELECT id, full_name FROM users WHERE role='scholar' ORDER BY full_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
  <head>
      <meta charset="UTF-8">
      <title>GSF Admin Console</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
     <style>
        :root { --sidebar-width: 250px; --primary-dark: #1e2229; --gsf-orange: #ff9933; }
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        .sidebar { width: var(--sidebar-width); height: 100vh; background: var(--primary-dark); position: fixed; left: 0; top: 0; color: white; z-index: 1000; padding-top: 20px; }
        .sidebar-brand { padding: 0 25px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px; }
        .nav-link { color: #adb5bd; padding: 12px 25px; transition: 0.3s; display: flex; align-items: center; border-left: 4px solid transparent; text-decoration: none; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(255,255,255,0.05); border-left-color: var(--gsf-orange); }
        .nav-link i { width: 25px; margin-right: 10px; }
        .main-content { margin-left: var(--sidebar-width); padding: 30px; }
        .top-navbar { background: white; padding: 15px 30px; margin: -30px -30px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        .section-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 35px; border: none; }
        .card-stat { border-radius: 12px; color: white; padding: 20px; border: none; }
        .section-title { font-weight: 700; color: #333; margin-bottom: 25px; border-left: 5px solid var(--gsf-orange); padding-left: 15px; font-size: 1.4rem; }
        .btn-gsf { background: var(--gsf-orange); color: white; font-weight: 600; }
        .btn-gsf:hover { background: #e68a00; color: white; }
        html { scroll-behavior: smooth; }
     </style>
  </head>
   <body>

      <div class="sidebar">
          <div class="sidebar-brand text-center">
               <h4 class="text-white"><i class="fas fa-crown text-warning"></i> GSF Admin</h4>
          </div>
            <nav class="nav flex-column">
                <a class="nav-link active" href="admin_dashboard.php"><i class="fas fa-chart-line"></i> Dashboard Overview</a>            
                <a class="nav-link" href="#certificates"><i class="fas fa-certificate"></i> Certificates</a>
                <a class="nav-link" href="#events"><i class="fas fa-calendar-alt"></i> Events/Shastrartha</a>
                <a href="admin_upload_content.php" class="btn btn-primary"><i class="fas fa-upload"></i> Upload Books/Journals</a>
                
                <hr class="mx-3 opacity-25">
                <a class="nav-link text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
      </div>

      <div class="main-content">
    
          <div class="top-navbar">
              <h5 class="mb-0">Admin Control Panel</h5>
             <div class="d-flex align-items-center">
                  <form action="manage_scholor_profile.php" method="GET" class="d-flex me-4">
                        <div class="input-group input-group-sm">
                           <input type="text" name="search_user" class="form-control" placeholder="Search Scholar by ID/Email..." required>
                           <button class="btn btn-warning" type="submit"><i class="fas fa-search"></i></button>
                       </div>
                  </form>
                  
                   <span class="me-3 text-muted">Welcome, Admin</span>
                   <img src="https://ui-avatars.com/api/?name=Admin&background=ff9933&color=fff" width="35" class="rounded-circle">
              </div>
           </div>

            <div id="stats" class="row g-4 mb-5">
                  <div class="col-md-4">
                       <a href="view_scholars.php" class="text-decoration-none">
                           <div class="card card-stat bg-primary shadow-sm h-100">
                              <h6>Total Scholars</h6> <h3><?php echo $total_scholars; ?></h3>
                              <small>Click to view list →</small>
                          </div>
                      </a>
                  </div>

                  <div class="col-md-4">
                       <a href="view_all_papers.php" class="text-decoration-none">
                          <div class="card card-stat bg-success shadow-sm h-100">
                             <h6>Total Papers</h6> <h3><?php echo $total_papers; ?></h3>
                             <small>Click to view repository →</small>
                          </div>
                       </a>
                   </div>

                      <div class="col-md-4">
                          <a href="view_pending_papers.php" class="text-decoration-none">
                              <div class="card card-stat bg-warning text-dark shadow-sm h-100">
                                   <h6>Pending Reviews</h6> <h3><?php echo $pending_papers; ?></h3>
                                    <small>Click to take action →</small>
                              </div>
                          </a>
                      </div>
            </div>

    
    <div class="row">
        <div class="col-md-6" id="certificates">
            <div class="section-card h-100">
                <h2 class="section-title">Quick Issue Certificate</h2>
                <form method="POST" enctype="multipart/form-data">
                    <label class="form-label small text-muted">Select Recipient</label>
                    <select name="scholar_id" class="form-select mb-3" required>
                        <option value="">-- Choose Scholar --</option>
                        <?php 
                        mysqli_data_seek($s_result, 0);
                        while($sl = mysqli_fetch_assoc($s_result)) {
                            echo "<option value='{$sl['id']}'>ID: {$sl['id']} | {$sl['full_name']}</option>";
                        }
                        ?>
                    </select>
                    <input type="text" name="cert_name" class="form-control mb-3" placeholder="Certificate Name (e.g. Workshop Participation)" required>
                    <input type="file" name="cert_file" class="form-control mb-3" accept=".pdf" required>
                    <button type="submit" name="upload_cert" class="btn btn-gsf w-100 py-2">
                        <i class="fas fa-file-upload me-2"></i>Upload Certificate
                    </button>
                </form>
            </div>
        </div>

           <div class="col-md-6" id="events">
    <div class="section-card h-100">
        <h2 class="section-title">Publish Event/Meeting</h2>
        <form method="POST" action="admin_dashboard.php">
            <input type="text" name="event_title" class="form-control mb-3" placeholder="Event Name / Shastrartha Title" required>
            <div class="mb-3">
                <label class="form-label small text-muted">Event Date & Time</label>
                <input type="datetime-local" name="event_date" class="form-control" required>
            </div>
            <input type="url" name="meet_link" class="form-control mb-3" placeholder="Google Meet / Zoom Link" required>
            <button type="submit" name="add_event" class="btn btn-dark w-100 py-2 mb-4">
                <i class="fas fa-bullhorn me-2"></i>Publish Event Now
            </button>
        </form>

       <div class="mt-4 border-top pt-3">
    <h6 class="fw-bold mb-3"><i class="fas fa-list me-2"></i>Recently Published Events</h6>
    <div class="table-responsive">
        <table class="table table-sm table-hover small">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Date & Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $admin_ev = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date ASC");
                if(mysqli_num_rows($admin_ev) > 0) {
                    while($ev = mysqli_fetch_assoc($admin_ev)) {
                        echo "<tr>
        <td>{$ev['title']}</td>
        <td>".date('d M, h:i A', strtotime($ev['event_date']))."</td>
        <td>
            <a href='{$ev['meet_link']}' target='_blank' class='btn btn-sm btn-outline-primary me-2' title='Join Link'>
                <i class='fas fa-link'></i>
            </a>
            <a href='admin_dashboard.php?delete_event={$ev['id']}' 
               class='btn btn-sm btn-outline-danger' 
               onclick='return confirm(\"Are you sure you want to delete this event?\")' title='Delete'>
                <i class='fas fa-trash'></i>
            </a>
        </td>
        </tr>";
                                 }
                            } else {
                                  echo "<tr><td colspan='3' class='text-center text-muted'>No events found in database.</td></tr>";
                                 }
                                 ?>
                            </tbody>
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

           <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>