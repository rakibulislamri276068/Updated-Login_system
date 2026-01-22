<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

/* Fetch all users */
$sql = "SELECT id, username, email, created_at FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th {
            background: #667eea;
            color: white;
            padding: 8px;
        }
        td {
            padding: 8px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container dashboard" style="width:600px;">
    <h2>Welcome, <?php echo $user['username']; ?> 🎉</h2>
    <p><strong>Your Email:</strong> <?php echo $user['email']; ?></p>

    <h3 style="margin-top:20px;">All Registered Users</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Created At</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['created_at']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No users found</td></tr>";
        }
        ?>
    </table>

    <a class="logout" href="logout.php">Logout</a>
</div>

</body>
</html>
