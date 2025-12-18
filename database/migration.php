<?php

$connection = mysqli_connect("localhost","root","","todoapp");

        if (!$connection ) {
            echo "Error in connection". mysqli_connect_error();


        }


    $sql = "CREATE TABLE IF NOT EXISTS tasks (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `title` VARCHAR(200) NOT NULL
    ) ";
    //create query
    mysqli_query($connection,$sql);
        //RUN QUERy

    mysqli_close($connection);

    // echo "<pre>";
    // var_dump($connection);




