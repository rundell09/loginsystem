<?php
session_start();
include("connect.php");

// Redirect to login if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Get logged-in user data
$email = $_SESSION['email'];
$query = $conn->prepare("SELECT * FROM users WHERE email = ?");
$query->bind_param("s", $email);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
         body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
            background-color: #f4f6f8;
        }
        header {
            background-color: #0078D7;
            color: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            margin: 0;
            font-size: 24px;
        }
        header a {
            color: white;
            text-decoration: none;
            background-color: #005A9E;
            padding: 8px 15px;
            border-radius: 6px;
            transition: 0.3s;
        }
        header a:hover {
            background-color: #004578;
        }
        .container {
            max-width: 900px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .welcome {
            font-size: 26px;
            font-weight: bold;
            color: #333;
            text-align: center;
        }
        .info {
            margin-top: 20px;
            text-align: center;
        }
        .info p {
            font-size: 18px;
            color: #555;
        }
        footer {
            text-align: center;
            padding: 20px;
            background-color: #0078D7;
            color: white;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
        </style>
  
</header>

<div class="container">
    <p class="welcome">Welcome, <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?> 👋</p>

    <div class="info">
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Account Created:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>
    </div>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> My Web System | All rights reserved.
</footer>

</body>
</html>