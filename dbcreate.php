<?php

$host = "127.0.0.1";
$user = "root";
$pw = "root";
$connection = new mysqli($host, $user, $pw,null,3306);

if($connection) {
    echo "Connection Successfully";
    $sql = "CREATE DATABASE IF NOT EXISTS testmb";
    if($connection -> query($sql)) {
        echo "Database Created<br>";
    }
    else {
        echo "Database Error".$connection->error;
    }
} else {
    echo "Database Error".$connection->error;
}

