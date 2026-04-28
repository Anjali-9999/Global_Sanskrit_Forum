<?php
// 1. Session ko start karna zaroori hai taaki usey khatam kiya ja sake
session_start();

// 2. Saare session variables ko khali karein
$_SESSION = array();

// 3. Session ko poori tarah destroy/khatam karein
session_destroy();

// 4. Logout ke baad user ko login page par bhej dein
header("Location: index.php");
exit();
?>