<?php 
session_start();

if (isset($_GET['id'])){
    $connection= mysqli_connect("localhost", "root", "", "todoapp");
    

if(!$connection){
    $_SESSION['errors'] = "Connection error" . mysqli_connect_error($connection);
}

$id = $_GET['id'];

$sql = "SELECT * FROM `tasks` WHERE `id` = $id";
$result = mysqli_query($connection, $sql);
$row = mysqli_fetch_row($result);
 
if (!$row ) {
    # code...
    $_SESSION['errors'] =  "data is not exists";
}else{
    $sql = "DELETE  FROM `tasks` WHERE `id` = $id";
    $result = mysqli_query($connection, $sql);
     $_SESSION['success'] = "data deleted corectely";
}

    //redirect
  header("location:../index.php");
}
