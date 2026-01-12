<?php
// معلومات الاتصال بقاعدة البيانات
$host = '127.0.0.1'; 
$dbname = 'teste';
$user = 'root';      
$pass = '';     
$charset = 'utf8mb4'; 

// إعدادات PDO للاتصال
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,      
    PDO::ATTR_EMULATE_PREPARES   => false,              
];

// إنشاء كائن الاتصال PDO
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
