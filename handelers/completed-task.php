<?php
session_start();

if (isset($_GET['id'])) {

    $connection = mysqli_connect("localhost", "root", "", "todoapp");

    if (!$connection) {
        $_SESSION['errors'] = "Connection error: " . mysqli_connect_error();
        header("Location: ../index.php");
        exit;
    }

    $id = $_GET['id'];

    // check if task exists
    $check = "SELECT * FROM tasks WHERE id = $id";
    $result = mysqli_query($connection, $check);
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        $_SESSION['errors'] = "Task not found";
    } else {
        $sql = "UPDATE tasks SET is_completed = 1 WHERE id = $id";
        mysqli_query($connection, $sql);
        $_SESSION['success'] = "Task marked as completed";
    }

    mysqli_close($connection);
}

header("Location: ../index.php");
exit;