<?php
$host='localhost'; $db='tienda_rapidos_y_furiosos'; $user='root'; $pass='';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('No se pudo conectar con la base de datos. Importa database/tienda_rapidos_y_furiosos.sql en phpMyAdmin y revisa config/database.php.');
}
