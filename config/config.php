<?php
    $db_host = 'localhost';
    $db_name ='student_management';
    $db_user= 'root';
    $db_password='minal@123';

    try {
        $dsn = "mysql:host=$db_host;$db_name;charset=utf8mb4";
        $pdo = new PDO($dsn, $db_user, $db_password,[
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
       
    } catch (Exception  $e) {
        die("DB is not connected...");
    }
?>