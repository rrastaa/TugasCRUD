<?php
    $ipserver = "localhost";

    $username = "root";
    $password = "";
    $database = "tugas2";

    $conn = mysqli_connect($ipserver, $username, $password, $database);

    try {
        $conn = new mysqli($ipserver, $username, $password, $database);
        
        
    } catch (Exception $e) {
        echo"Failed"
        ;
    }
?>