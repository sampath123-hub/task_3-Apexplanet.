<?php
session_start();

include 'config.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];

    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){

        $row = mysqli_fetch_assoc($result);

        if(password_verify($password,$row['password'])){

            $_SESSION['user']=$username;

            header("Location: dashboard.php");

        }else{
            echo "Wrong Password";
        }

    }else{
        echo "User Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

<h2>Login</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

<a href="register.php">Register Here</a>

</div>

</body>
</html>