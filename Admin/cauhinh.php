<?php
    header("Content-type: text/html; charset=utf-8");

    $servername = "localhost";
    $username = "root";
    $password = "123456"; 
    $dbname = "shopdocongso"; 

    $connect = new mysqli($servername, $username, $password, $dbname);

    if ($connect->connect_error) {
        die("Kết nối thất bại: " . $connect->connect_error);
    }

    $connect->set_charset("utf8");
?>