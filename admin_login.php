<?php
session_start();
include('db_connect.php'); // Aapki database connection file

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Query: Email aur Role check karein
$query = "SELECT * FROM users WHERE email='$email' AND role='admin' LIMIT 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    
    // HASHED PASSWORD CHECK KARNE KA SAHI TARIKA:
    if (password_verify($password, $row['password'])) { 
    $_SESSION['admin_id'] = $row['id'];
    $_SESSION['admin_name'] = $row['full_name'];
    $_SESSION['role'] = 'admin'; // <--- KYA YEH LINE HAI?
    header("Location: admin_dashboard.php");
    exit();
} else {
        $error = "Wrong Password! ";
    }
} else {
    $error = "Admin account not found!";
}
}
?>

<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | GSF Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/image/Logo.jpg');
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
        }
        .btn-admin {
            background-color: #ff9933; /* Saffron touch for Sanskrit theme */
            color: white;
            font-weight: bold;
        }
        .btn-admin:hover { background-color: #e68a00; color: white; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <img src="assets/img/gsf-logo.jpeg" width="100" height="100" alt="Logo">
        <h4 class="mt-2 fw-bold text-dark">GSF Admin Portal</h4>
        
    </div>

    <?php if(isset($error)) { echo "<div class='alert alert-danger small'>$error</div>"; } ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Email ID</label>
            <input type="email" name="email" class="form-control" placeholder="admin@example.com" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" name="login" class="btn btn-admin w-100 py-2">LOG IN</button>
    </form>
    
    <div class="text-center mt-3">
        <a href="index.php" class="text-decoration-none small">← Back to Home</a>
    </div>
</div>

</body>
</html>