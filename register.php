<?php
include('dbconnect.php');


if($_SERVER['REQUEST_METHOD']=="POST"){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];


    $checkUsername = "select * from users where USERNAME = '$username'";
    $checkUsernameResult = mysqli_query($con,$checkUsername);

    if(mysqli_num_rows($checkUsernameResult)>0){
        echo "user already exist";
    }else{
        $sql = "insert into users (USERNAME,EMAIL,PASSWORD) values ('$username','$email','$password')";

        $result = mysqli_query($con,$sql);
    
    
        if($result){
            echo "successfully insert";
            echo "<h2>"."Login Successfull"."</h2>";
            echo "<script>setTimeout(function(){location.href='login.php';},1500);</script>";
        };
        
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

<style>

</style>
<body>
    <form action="" method="POST">
        <h2>Registration Form</h2>
        <input type="text" name="username" id="" placeholder="enter your username" required>
        <input type="password" name="password" id="" placeholder="enter your password" required>
        <input type="email" name="email" id="" placeholder="enter your email" required>
        <button type="submit">Register</button>
    </form>
</body>
</html>