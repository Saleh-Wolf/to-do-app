<?php
$connection = mysqli_connect("localhost","root","","todoapp");

        if (!$connection ) {
            echo "Error in connection". mysqli_connect_error();


        }

        $sql= "ALTER TABLE tasks ADD is_completed TINYINT(1) DEFAULT 0, ADD created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;";
                        

                 mysqli_query($connection,$sql);
                //RUN QUERy

                mysqli_close($connection);