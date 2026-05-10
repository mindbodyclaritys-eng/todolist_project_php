<?php
include('dbconnect.php');

$id = $_GET['user_id'];
echo $id;

$sql = "update tasks set status = 'completed' where id = '$id'";

$result = mysqli_query($con,$sql);

if($result){
    echo "updated hogaya ";
    echo "<script>setTimeout(function(){location.href='dashboard.php';},1500);</script>";
};
echo mysqli_error($con);

?>