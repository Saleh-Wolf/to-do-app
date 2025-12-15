<?php
session_start();
$connection= mysqli_connect("localhost", "root", "", "todoapp");

if(!$connection){
    echo "Connection error" . mysqli_connect_error($connection);
}


if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['title'])){
   //connetion then query then close the connection
$title = trim(htmlspecialchars(htmlentities($_POST['title'])));

//create table 

$sql = "INSERT INTO `tasks`(`title`) VALUES ('$title')"; 
$result = mysqli_query($connection,$sql);
  if(mysqli_affected_rows($connection) == 1){
        $_SESSION['success'] = "data inserted corectely";


  }
  //redirect
  header("location:../index.php");

}