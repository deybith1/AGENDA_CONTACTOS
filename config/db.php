<?php
// Configuración local de XAMPP. En hosting, reemplaza estos valores por los datos del proveedor.
$host = 'localhost';
$dbname = 'agenda_contactos';
$username = 'root';
$password = ''; // XAMPP normalmente utiliza root sin contraseña por defecto.
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('No se pudo conectar con la base de datos. Revisa config/db.php y que MySQL esté iniciado.');
}
