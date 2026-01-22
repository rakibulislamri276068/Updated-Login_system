<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <!-- ✅ CSS LINK (VERY IMPORTANT) -->
    <link rel="stylesheet" href="./style.css">
</head>
<body>

<div class="container">
    <h2>Login</h2>

    <?php if (isset($error)) { ?>
        <p style="color:red; text-align:center;">
            <?php echo $error; ?>
        </p>
    <?php } ?>

    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <a href="signup.php">Create new account</a>
</div>

</body>
</html>
