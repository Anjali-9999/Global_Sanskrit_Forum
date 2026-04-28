<?php
include 'db_connect.php';

// 1. Session start hona zaroori hai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error_message = "";

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    // Yahan se 'AND role=scholar' hata diya taaki Admin bhi select ho sake
    $query = "SELECT * FROM users WHERE username = '$user'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $data = mysqli_fetch_assoc($result);
        
        if (password_verify($pass, $data['password'])) {
            // Session Variables set karein
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['full_name'] = $data['full_name'];
            $_SESSION['role'] = $data['role']; // Database se jo role hai wahi session mein jayega

            // 2. Role-based Redirection
            if ($data['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: scholar_dashboard.php");
            }
            exit();
        } else {
            $error_message = "Invalid Password!";
        }
    } else {
        $error_message = "Username not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Scholar Login | Global Sanskrit Forum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1544640808-32ca72ac7f67?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 400px;
        }
        .login-icon { color: #FF9933; font-size: 50px; margin-bottom: 20px; }
        .btn-login { background: #FF9933; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: bold; }
        .btn-login:hover { background: #e68a00; }
    </style>
</head>
<body>

<div class="login-glass text-center">
     <div class="text-center mb-4">
        <img src="assets/img/gsf-logo.jpeg" width="100" height="100" alt="Logo">
        <h4 class="mt-2 fw-bold text-dark">GSF Scholor Login</h4>
        
    </div>
    
    <?php if(isset($_GET['registration']) && $_GET['registration'] == 'success'): ?>
        <div class="alert alert-success py-2 small">Account Created! Please Login.</div>
    <?php endif; ?>

    <?php if($error_message != ""): ?>
        <div class="alert alert-danger py-2 small"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form action="scholar_login.php" method="POST">
        <div class="mb-3 text-start">
            <label class="form-label small">Username</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-user text-muted"></i></span>
                <input type="text" name="username" class="form-control border-start-0" placeholder="Username" required>
            </div>
        </div>

        <div class="mb-4 text-start">
            <label class="form-label small">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" name="password" class="form-control " placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" name="login" class="btn btn-login w-100 mb-3">Login to Dashboard</button>
        
        <div class="text-muted small">
            New here? <a href="register.php" class="text-warning fw-bold text-decoration-none">Create Account</a>
        </div>
    </form>
</div>

</body>
</html>