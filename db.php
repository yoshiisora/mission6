<?php
$dsn = 'mysql:dbname=*********:;host=localhost';
$user = '*******';
$password = '**********';
$pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE=>PDO::ERRMODE_WARNING));

$sql_users = "CREATE TABLE IF NOT EXISTS users"
."("
."id INT AUTO_INCREMENT PRIMARY KEY,"
."username VARCHAR(50) NOT NULL,"
."password VARCHAR(255) NOT NULL,"
."group_code VARCHAR(50) NOT NULL,"
."created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP"
.")";
$stmt = $pdo->query($sql_users);

$sql = "CREATE TABLE IF NOT EXISTS shops"
."("
."id INT AUTO_INCREMENT PRIMARY KEY,"
."group_code VARCHAR(50) NOT NULL,"
."user_id INT NOT NULL,"
."shop_name VARCHAR(100) NOT NULL,"
."area VARCHAR(50),"
."category VARCHAR(50),"
."url text,"
."memo text,"
."status TINYINT DEFAULT 0,"
."created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP"
.")";
$stmt = $pdo->query($sql);





?>