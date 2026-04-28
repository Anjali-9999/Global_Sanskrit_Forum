<?php
session_start();
include 'db_connect.php';

$data = json_decode(file_get_contents("php://input"));

if($data) {
    $email = $data->email;
    $name = $data->name;
    
    // Check karein ki user pehle se hai ya nahi
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    if(mysqli_num_rows($check) > 0) {
        $user = mysqli_fetch_assoc($check);
    } else {
        // Naya Scholar insert karein
        mysqli_query($conn, "INSERT INTO users (full_name, email, role) VALUES ('$name', '$email', 'scholar')");
        $id = mysqli_insert_id($conn);
        $user = ['id' => $id, 'full_name' => $name];
    }
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = 'scholar';
    echo json_encode(['status' => 'success']);
}
?>