<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $db_name = "layerspark";

    $conn = mysqli_connect($servername, $username, $password, $db_name);
    if($conn->connect_error){
        die("connection failed".$con->connect_error);
    }
    echo"";
?>  