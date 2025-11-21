<?php
global $connection;
include 'dbconfig.php';

    $sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remark TEXT NULL
)";

    if($connection->query($sql)) {
        echo "User table is created <br>";
    } else {
        echo "Table Creation Error".$connection->error;
    }

    $connection->close();

?>