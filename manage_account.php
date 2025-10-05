<?php
// manage_account.php
include 'db_connect.php';
check_login();

$user_id = $_SESSION['user_id'];
$message = '';

// Fetch current user data
$sql_fetch = "SELECT * FROM users WHERE id = $user_id";
$result_fetch = $conn->query($sql_fetch);
$user_data = $result_fetch->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_name = $conn->real_escape_string($_POST['full_name']);
    $new_mobile = $conn->real_escape_string($_POST['mobile']);

    $sql_update = "UPDATE users SET full_name = '$new_name', mobile = '$new_mobile' WHERE id = $user_id";
    
    if ($conn->query($sql_update) === TRUE) {
        $message = "Account updated successfully!";
        // Re-fetch updated data
        $result_fetch = $conn->query($sql_fetch);
        $user_data = $result_fetch->fetch_assoc();
    } else {
        $message = "Error updating account: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Account</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        input[type="text"], input[type="password"] { width: 300px; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ccc; border-radius: 4px; display: block; }
        button { background-color: blue; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px; }
    </style>
</head>
<body>
    <h1>Manage Account</h1>
    <a href="posts.php">Back to Dashboard</a>
    <hr>
    <p style="color:green; font-weight: bold;"><?php echo $message; ?></p>
    
    <form action="manage_account.php" method="post">
        <label for="full_name">Full Name</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user_data['full_name'] ?? ''); ?>">

        <label for="mobile">Mobile Number</label>
        <input type="text" name="mobile" value="<?php echo htmlspecialchars($user_data['mobile'] ?? ''); ?>">

        <label for="new_password">New Password (to keep, leave blank)</label>
        <input type="password" name="new_password" placeholder="New Password">
        
        <button type="submit">Save Changes</button>
        <button type="button" onclick="location.href='posts.php'" style="background-color: gray;">Cancel</button>
    </form>
</body>
</html>