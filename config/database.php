<?php

try {
    $host = 'mysql';
    $dbname = getenv('MYSQL_DATABASE');
    $password = getenv('MYSQL_ROOT_PASSWORD');
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", 'root', $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    echo "connection failed" . $e->getMessage();
}

?>