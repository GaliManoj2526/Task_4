<?php
// login.php
include 'db_connect.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT id, username, password, role FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // --- SECURITY WARNING: Placeholder Password Check ---
        // In production, use password_verify($password, $user['password'])
        if ($password == '') { 
        // ---------------------------------------------------

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("location: posts.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <style>
        /* Minimal CSS to match the video style */
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f4; }
        .login-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; text-align: center; }
        input[type="text"], input[type="password"] { width: 90%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { background-color: #5cb85c; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        button[type="button"] { background-color: #6c757d; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>
        <form action="login.php" method="post">
            <p style="color:red; font-weight: bold;"><?php echo $error; ?></p>
            <label for="username">Username or Mobile</label>
            <input type="text" name="username" required value="admin">
            <label for="password">Password</label>
            <input type="password" name="password" required value="test12345">
            <button type="submit" style="background-color: blue;">LOGIN</button>
            <button type="button" onclick="alert('Registration not implemented in this demo.')">REGISTER</button>
        </form>
    </div>
</body>
</html>