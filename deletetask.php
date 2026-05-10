<?php
include('dbconnect.php');

$user_id = $_GET['id'];

$sql = "delete from tasks where id = '$user_id'";

$result = mysqli_query($con,$sql);

if($result){
    echo "deleted successfully".$user_id;
}
echo mysqli_error($con);
?>