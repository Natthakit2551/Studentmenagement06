<?php
    
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "studentmenagement";

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        die("การเชื่อมต่อล้มเหลว: " . $conn->connect_error);
    }
    ?>