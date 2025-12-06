<?php
session_start();
if(isset($_SESSION["user"])){
    header("location: index.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="styless.css">

</head>
<body>
    <div class="container">
        <?php
    
        if(isset($_POST["submit"])){
            $fullname=$_POST["fullname"];
            $email=$_POST["email"];
            $password=$_POST["password"];
            $confirm=$_POST["confirm"];
            $passwordHash=password_hash($password,PASSWORD_DEFAULT);
            $error=array();
            if(empty($fullname)OR empty($email) OR empty($password) OR empty($confirm)){
                array_push($error,"All fileds are required");
            }
            if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
                array_push($error,"Email is not valid");
            }
            if(strlen($password)<4){
                array_push($error,"password must be aleast 8 charachter long");
            }
            if($password!==$confirm){
                array_push($error,"password does not match");
            }
             require_once "connection.php";
            $sql="SELECT * FROM user WHERE email='$email'";
            $result=mysqli_query($con,$sql);
            $rowCount=mysqli_num_rows($result);
            if($rowCount>0){
                array_push($error,"emial already exists");
            }

            if(count($error)>0){
                foreach($error as $err){
                    echo "<div class='alert alert-danger'>$err</div>";
                }
            }else{
               
                $sql="INSERT INTO user(full_name,email,password) VALUES ( ?, ?, ?)";
                $stmt=mysqli_stmt_init($con);
                $prepareStmt=mysqli_stmt_prepare($stmt,$sql);
                if($prepareStmt){
                    mysqli_stmt_bind_param($stmt,"sss",$fullname,$email,$passwordHash);
                    mysqli_stmt_execute($stmt);
                    echo"<div class='alert alert-success'>you successfully registraed</div>";
                }
                else{
                    die("something wrong");
                }
            }
        }
        
        ?>
        <form action="registration.php" method="post">
         
                <div class="form-group">
                    <input type="text" class="form-control" name="fullname" placeholder="full name:">
                </div>
                <div class="form-group">
                    <input type="email" class="form-control" name="email" placeholder="email:">
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="password:">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="confirm" placeholder="confirm password:">
                </div>
                <div class="form-btn">
                <input  type="submit" value="Register" class="btn btn-primary" name="submit"  >
                   
                </div>
        </form>
         <div><p>Already Registered <a href="login.php">Login Here</a></p></div>
    </div>
    
</body>
</html>