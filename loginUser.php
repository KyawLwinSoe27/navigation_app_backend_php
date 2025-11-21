<?php

global $connection;
include "dbconfig.php";

if(isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $response = array();

    $sql = "SELECT * FROM users WHERE username=? and password=?";

    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()) {
        $response["message"] =  "Login Successfully.";
        $response["user"] = $row;
//        echo "Hello ".$row['firstname']. " " . $row['lastname'];
    } else {
        $response["message"] =  "Username or password not correct";
    }

    $connection->close();
    echo json_encode($response);
} else {
    echo "Username and Password is required";
}

