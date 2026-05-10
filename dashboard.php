<?php
include('dbconnect.php');
session_start();

if(!isset($_SESSION['user_id'])){
    header('Location:login.php');
    exit();
};
$user_id = $_SESSION['user_id'];
$sql = "select * from tasks where user_id = '$user_id'";
$result = mysqli_query($con,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    

.todo-cont {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    height: 90vh;
    width: 100%;
}

.todo-display {
    border: 1px solid black;
    padding: 10px 13px;

}

input,
button {
    padding: 10px 12px;

}

.complete-style{
    border:1px solid black;
    border-radius:20px;
    padding: 3px;

}

.style-cont{
    display: flex;
    /* flex-direction:column; */
    justify-content: space-between;
    align-items: center;
    border: 1px solid black;
    margin-top: 2vh;
}

.tasks-display{
    margin-top: 5vh;
}

.task-style {
    padding: 10px;
    margin: 0;
}

.img-style {
    width: 40px;
    height: 40px;
}

.userh1-style{
    text-align: center;
}
</style>
<?php
echo "<h1 class='userh1-style'>".$_SESSION['username']. " to do list "."</h1>";
?>
<body>

    <div class="todo-cont">
        <div class="todo-display">
            <h1>TO DO LIST APP</h1>
            <form action="addtasks.php" method="POST">
                <input type="text" name="task" id="" placeholder="Enter your tasks">
                <button type="submit" class="add-btn">ADD</button>
            </form>
            <div class="tasks-display">
                <?php
                    while($data = mysqli_fetch_assoc($result)){
                ?>
                <div class="style-cont">
                    
                        <h3 class="task-style"><?php echo $data['task']; ?></h3>
                        <?php if($data['status'] == 'pending'){
                        ?>
                            <a href='completed.php?user_id=<?php echo $data['id']; ?>' class="complete-style">pending</a>
                        <?php

                        }else{
                            echo "<p class='complete-style'>"."✅ Done"."</p>";
                        };
                        echo mysqli_error($con);
                        ?>
                        <a href='deletetask.php?id=<?php echo $data['id']; ?>'>

                            <img onclick="return confirm ('do you want to delete')" class="img-style" src="delete.png" alt="">
                        </a>
                        </div>
                <?php
                 }
                 ?>
            </div>
        </div>
    </div>
</body>
</html>