<?php

global $connection;
include "dbconfig.php";

    $fname = "John";
    $lname = "Smith";
    $email = "john@gmail.com";
    $username = "johnsmith";
    $password = "johnsmith";
    $remark = "";


    $sql = "INSERT INTO users(firstname, lastname, email, username, password, remark) VALUES (?,?,?,?,?,?)";

    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ssssss", $fname, $lname, $email, $username, $password);
