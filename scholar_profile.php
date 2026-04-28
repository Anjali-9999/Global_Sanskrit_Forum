<?php
include 'db_connect.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'scholar') {
    header("Location: scholar_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// 1. UPDATE PROFILE LOGIC
if (isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $spec = $_POST['specialization'];

    $update_sql = "UPDATE users SET full_name='$name', email='$email', specialization='$spec' WHERE id='$user_id'";
    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['full_name'] = $name; // Session update karein taaki dashboard par naya naam dikhe
        $message = "<div class='alert alert-success'>Profile updated successfully!</div>";
    }
}

// 2. CHANGE PASSWORD LOGIC
if (isset($_POST['change_password'])) {
    $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $pass_sql = "UPDATE users SET password='$new_pass' WHERE id='$user_id'";
    if (mysqli_query($conn, $pass_sql)) {
        $message = "<div class='alert alert-success'>Password changed successfully!</div>";
    }
}

// 3. DELETE ACCOUNT LOGIC
if (isset($_POST['delete_account'])) {
    $del_sql = "DELETE FROM users WHERE id='$user_id'";
    if (mysqli_query($conn, $del_sql)) {
        session_destroy();
        echo "<script>alert('Account deleted successfully.'); window.location='register.php';</script>";
        exit();
    }
}

// Fetch current user data
$user_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile | GSF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; }
        .profile-card { border-radius: 15px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .btn-update { background: #FF9933; color: white; border: none; }
        .btn-update:hover { background: #e68a00; color: white; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="scholar_dashboard.php" class="btn btn-sm btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            
            <?php echo $message; ?>

            <div class="card profile-card mb-4">
                <div class="card-header bg-white fw-bold">Edit Profile Details</div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo $user_data['full_name']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $user_data['email']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Specialization</label>
                            <select name="specialization" class="form-select">
                                <option value="Veda" <?php if($user_data['specialization']=='Veda') echo 'selected'; ?>>Veda</option>
                                <option value="Vyakarana" <?php if($user_data['specialization']=='Vyakarana') echo 'selected'; ?>>Vyakarana</option>
                                <option value="Sahitya" <?php if($user_data['specialization']=='Sahitya') echo 'selected'; ?>>Sahitya</option>
                                <option value="Nyaya" <?php if($user_data['specialization']=='Nyaya') echo 'selected'; ?>>Nyaya</option>
                            </select>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-update px-4">Save Changes</button>
                    </form>
                </div>
            </div>

            <div class="card profile-card mb-4">
                <div class="card-header bg-white fw-bold">Security</div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Enter new password" required>
                        </div>
                        <button type="submit" name="change_password" class="btn btn-outline-dark">Update Password</button>
                    </form>
                </div>
            </div>

            <div class="card profile-card border-danger mb-5">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-danger fw-bold mb-0">Danger Zone</h6>
                        <small class="text-muted">Deleting your account will remove all your papers and data permanently.</small>
                    </div>
                    <form action="" method="POST" onsubmit="return confirm('Are you absolutely sure? This cannot be undone.');">
                        <button type="submit" name="delete_account" class="btn btn-danger">Delete My Account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>