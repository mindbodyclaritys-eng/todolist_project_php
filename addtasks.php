<?php

include('dbconnect.php');
session_start();

if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['task'])){
    $task = $_POST['task'];
    $user_id = $_SESSION['user_id'];

$sql = "insert into tasks (user_id,task,status)
values
('$user_id','$task','pending')
";

$result = mysqli_query($con,$sql);

if($result){
    echo "successfully inserted" ."<h2>" ."$task". "</h2>";
    echo "<script>setTimeout(function(){location.href='dashboard.php';},1500);</script>";
};
echo mysqli_error($con);
}
?>