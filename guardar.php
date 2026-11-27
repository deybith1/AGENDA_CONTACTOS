<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: crear.php'); exit; }
verify_csrf();
$nombre = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$email = trim($_POST['email'] ?? '');
$direccion = trim($_POST['direccion'] ?? '');
$notas = trim($_POST['notas'] ?? '');
$errores = [];
if ($nombre === '') $errores[] = 'El nombre es obligatorio.';
if ($apellido === '') $errores[] = 'El apellido es obligatorio.';
if ($telefono === '') $errores[] = 'El teléfono es obligatorio.';
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = 'El correo electrónico no tiene un formato válido.';
if (mb_strlen($telefono) > 30) $errores[] = 'El teléfono no debe superar 30 caracteres.';
if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) $errores[] = 'Debes seleccionar una fotografía.';
if ($errores) { flash('error', implode(' ', $errores)); header('Location: crear.php'); exit; }
try {
    $foto = save_photo($_FILES['foto']);
    $stmt = $pdo->prepare("INSERT INTO contactos (nombre, apellido, telefono, foto, email, direccion, notas) VALUES (:nombre, :apellido, :telefono, :foto, :email, :direccion, :notas)");
    $stmt->execute(['nombre'=>$nombre,'apellido'=>$apellido,'telefono'=>$telefono,'foto'=>$foto,'email'=>$email ?: null,'direccion'=>$direccion ?: null,'notas'=>$notas ?: null]);
    flash('success', 'El contacto se guardó correctamente.');
    header('Location: index.php'); exit;
} catch (Throwable $e) {
    if (isset($foto)) delete_photo($foto);
    error_log($e->getMessage());
    flash('error', 'No fue posible guardar el contacto. Verifica los datos e inténtalo de nuevo.');
    header('Location: crear.php'); exit;
}
