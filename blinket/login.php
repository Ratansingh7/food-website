<?php
session_start();
if(isset($_SESSION["user"]) || isset($_SESSION["admin"])){
    // already logged in, redirect accordingly
    header("location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<?php
if(isset($_POST["login"])){
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    require_once "connection.php"; // use your same connection file

    // ---------- (1) Check for Admin (hardcoded) ----------
    if($email === "admin@gmail.com" && $password === "123"){
        $_SESSION["admin"] = "admin";
        header("Location: /crud/index.php"); // your admin panel
        exit;
    }

    // ---------- (2) Otherwise check for customer ----------
    $sql = "SELECT * FROM user WHERE email='$email'";
    $result = mysqli_query($con, $sql);
    $user = mysqli_fetch_array($result, MYSQLI_ASSOC);

    if($user){
        if(password_verify($password, $user["password"])){
            $_SESSION["user"] = $user["email"];
            header("Location: index.php"); // customer home page
            exit;
        } else {
            echo "<div class='alert alert-danger'>Password does not match</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Email does not exist</div>";
    }
}
?>
    <div class="card p-4 shadow" style="max-width:400px;margin:auto;">
        <h3 class="text-center mb-3">Login</h3>
        <form action="" method="post">
            <div class="form-group mb-3">
                <input type="email" placeholder="Email" name="email" class="form-control" required>
            </div>
            <div class="form-group mb-3">
                <input type="password" placeholder="Password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <input type="submit" name="login" value="Login" class="btn btn-primary w-100">
            </div>
        </form>
        <div class="mt-3 text-center">
            <p>Not registered yet? <a href="registration.php">Register here</a></p>
        </div>
    </div>
</div>
</body>
</html>
