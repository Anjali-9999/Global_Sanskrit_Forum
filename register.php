<?php
include 'db_connect.php'; // Aapka purana connection file

if (isset($_POST['register'])) {
    // Data sanitize karna zaroori hai hackers se bachne ke liye
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $spec = $_POST['specialization'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encryption

    // Database mein entry
    $sql = "INSERT INTO users (full_name, username, email, specialization, password, role) 
            VALUES ('$name', '$user', '$email', '$spec', '$pass', 'scholar')";

    if (mysqli_query($conn, $sql)) {
        // Successful registration ke baad login page par bhejna
        header("Location: scholar_login.php?registration=success");
        exit(); // Execution rokne ke liye
    } else {
        // Agar username pehle se hai toh error dikhayega
        echo "<script>alert('Username already taken! Try another one.'); window.location='register.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join the Forum | Scholar Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .reg-container { margin-top: 50px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); border-radius: 20px; overflow: hidden; background: white; }
        .reg-side-info { background: linear-gradient(135deg, #FF9933, #FFCC33); color: white; padding: 40px; display: flex; flex-direction: column; justify-content: center; }
        .reg-form-area { padding: 40px; }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #ddd; }
        .btn-join { background: #FF9933; color: white; border-radius: 10px; padding: 12px; font-weight: bold; transition: 0.3s; border: none; }
        .btn-join:hover { background: #e68a00; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container">
    <div class="row reg-container">
        <div class="col-md-5 reg-side-info text-center">
            <i class="fas fa-feather-alt fa-4x mb-4"></i>
            <h2 class="fw-bold">Join the Community</h2>
            <p class="mt-3">"न हि ज्ञानेन सदृशं पवित्रमिह विद्यते"<br><small>(Knowledge is the purest thing in this world)</small></p>
            <ul class="text-start mt-4 list-unstyled">
                <li><i class="fas fa-check-circle me-2"></i> Get your research verified</li>
                <li><i class="fas fa-check-circle me-2"></i> Connect with Global Experts</li>
                <li><i class="fas fa-check-circle me-2"></i> Receive Digital Certificates</li>
            </ul>
        </div>

        <div class="col-md-7 reg-form-area">
            <h3 class="mb-4 fw-bold text-dark">Create Scholar Account</h3>
            <form action="register.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name </label>
                    <input type="text" name="full_name" class="form-control"  required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control"  required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Specialization</label>
                    <select name="specialization" class="form-select" style="border-radius:10px; padding:12px;">
                        <option value="Veda">Veda & Upanishad</option>
                        <option value="Vyakarana">Vyakarana </option>
                        <option value="Sahitya">Sahitya (Literature)</option>
                        <option value="Nyaya">Nyaya & Darshana</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label">Secure Password</label>
                    <input type="password" name="password" class="form-control"  required>
                </div>
                <button type="submit" name="register" class="btn btn-join w-100 shadow">Start Your Journey</button>
                <p class="text-center mt-3 text-muted">Already have an account? <a href="scholar_login.php" class="text-warning fw-bold text-decoration-none">Login here</a></p>
            </form>
            <script src="https://accounts.google.com/gsi/client" async defer></script>

<div class="mb-3 text-center">
    <div id="g_id_onload"
         data-client_id="371414034727-hne93dnru7mukhbdc53nhmo0hgcp9hff.apps.googleusercontent.com" 
         data-context="signup"
         data-ux_mode="popup"
         data-callback="handleCredentialResponse"
         data-auto_prompt="false">
    </div>

    <div class="g_id_signin w-100"
         data-type="standard"
         data-shape="rectangular"
         data-theme="outline"
         data-text="signup_with"
         data-size="large"
         data-logo_alignment="left">
    </div>
</div>
        </div>
    </div>
</div>
<script>
function handleCredentialResponse(response) {
    // Google se milne wala data decode karna
    const responsePayload = parseJwt(response.credential);

    // Data ko PHP process file par bhejna
    fetch('google_auth_process.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            full_name: responsePayload.name,
            email: responsePayload.email,
            id_token: response.credential
        })
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            window.location.href = 'scholar_dashboard.php';
        } else {
            alert("Google Registration Failed!");
        }
    });
}

function parseJwt(token) {
    var base64Url = token.split('.')[1];
    var base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
    return JSON.parse(window.atob(base64));
}
</script>

</body>
</html>