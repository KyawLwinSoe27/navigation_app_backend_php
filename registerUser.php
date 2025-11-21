<?php
global $connection;
include "dbconfig.php";


if(isset($_POST['fname']) &&
    isset($_POST['lname']) &&
    isset($_POST['email']) &&
    isset($_POST['username']) &&
    isset($_POST['password']) &&
    isset($_POST['remark'])
) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $remark = $_POST['remark'];

    //    $fname = "John";
//    $lname = "Smith";
//    $email = "john@gmail.com";
//    $username = "johnsmith";
//    $password = "johnsmith";
//    $remark = "";


    $sql = "INSERT INTO users(firstname, lastname, email, username, password, remark) VALUES (?,?,?,?,?,?)";

    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ssssss", $fname, $lname, $email, $username, $password, $remark);
    if($stmt->execute()) {
        echo "One user registered successfully<br>";
    } else {
        echo "Registered failed".$connection->error;
    }
    $connection->close();
} else {
    echo "<br> No Post ";
}

