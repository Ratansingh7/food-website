<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .dashboard-card {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            text-align: center;
            width: 350px;
        }
        .dashboard-card h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .dashboard-card p {
            margin-bottom: 30px;
            color: #555;
        }
        .dashboard-links a {
            display: block;
            margin: 10px 0;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s;
        }
        .dashboard-links a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="dashboard-card">
        <h2>Welcome, <?php echo $_SESSION['admin']; ?>!</h2>
        <p>This is your dashboard.</p>

        <div class="dashboard-links">
            <a href="index.php">Admin Panel</a>
            <a href="logout.php">logout</a>
        </div>
    </div>

    <!-- Bootstrap JS (Optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
