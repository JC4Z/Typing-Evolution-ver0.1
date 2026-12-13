<?php 
    $servername = "csmysql";
    $username = "dca06";
    $password = "Dca-123";
    $database = "dca06";

    $db_con = mysqli_connect($servername, $username, $password, $database);
    
    if(!$db_con)
    {
        die("Connection Failed!". mysqli_connect_error());
    }
?>