<?php
session_start();

//If already logged in, go straight to dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

//Only run this block when the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //Get form data
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    //Connect to the database
    $conn = mysqli_connect("localhost", "root", "", "user_auth");
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    //Prepared statement
    $stmt = mysqli_prepare($conn, "SELECT password_hash FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);

    //Execute and get result
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    //Does the user exist?
    if ($row = mysqli_fetch_assoc($result)) {
        //Compare the typed password with the stored hash
        if (password_verify($password, $row['password_hash'])) {
            //Success
            //Store username in session and redirect
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit();
        }
    }

    //User wasn't found or password was wrong
    $error = "Invalid username or password.";

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5;
               display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #fff; padding: 30px 40px; border-radius: 8px;
               box-shadow: 0 2px 10px rgba(0,0,0,.15); width: 300px; }
        input[type=text], input[type=password] { width: 100%; padding: 8px; margin: 6px 0 14px;
               box-sizing: border-box; }
        input[type=submit] { width: 100%; padding: 10px; background: #2d6cdf; color: #fff;
               border: none; border-radius: 4px; cursor: pointer; }
        input[type=submit]:hover { background: #1f55b8; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Login</h2>
        <?php if (!empty($error)) echo "<p class='error'>" . htmlspecialchars($error) . "</p>"; ?>
        <form method="POST" action="">
            Username: <input type="text" name="username" required>
            Password: <input type="password" name="password" required>
            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>