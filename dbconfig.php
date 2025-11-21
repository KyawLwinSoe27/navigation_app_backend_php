<?php

 $host = "127.0.0.1";
 $user = "root";
$password = "root";
$port = "3306";
$dbname = "testmb";

 $connection = new mysqli($host, $user, $password, $dbname, $port);

//if($connection) {
//    echo "connection! <br>";
//} else {
//    echo "Connection Error".$connection->error;
//}


?>