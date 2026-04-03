<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $host = "127.0.0.1";
    $user = "root";
    $password = "senha123";
    $db = "crud_php";

try {
    $conn = mysqli_connect($host,$user,$password,$db);

    echo "Connected Successfully!";
} catch (mysqli_sql_exception $e) {
    $error = "Connection Error : " . $e->getMessage();
    echo $error;
    }
?>