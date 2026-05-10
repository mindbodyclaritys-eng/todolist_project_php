<?php
include('dbconnect.php');
session_start();

if($_SERVER['REQUEST_METHOD']=="POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "select * from users where username = '$username' or email = '$username'";

    $result = mysqli_query($con,$sql);

    if(mysqli_num_rows($result)>0){
        if($data = mysqli_fetch_assoc($result)){
            if($data['PASSWORD']==$password){
                $_SESSION['username'] = $username;
                $_SESSION['user_id'] = $data['id'];
                echo "<h2>"."Login Successfull"."</h2>";
                echo "<script>setTimeout(function(){location.href='dashboard.php';},1500);</script>";
            }else{
                echo "<h2>"."Invalid Password"."</h2>";
            };
            
        };
    }else{
        echo "<h2>"."record not found"."</h2>";
    };
    echo mysqli_error($con);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <form action="" method="POST">
        <h2>Login Form</h2>
        <input type="text" name="username" id="" placeholder="enter your username" required>
        <input type="password" name="password" id="" placeholder="enter your password" required>
        <button type="submit">Register</button>
    </form>
    <script>
    </script>
</body>

</html>