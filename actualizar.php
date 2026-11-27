<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM contactos WHERE id = :id");
$stmt->execute(['id'=>$id ?: 0]);
$actual = $stmt->fetch();
if (!$actual) { flash('error', 'El contacto no existe.'); header('Location: index.php'); exit; }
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
if ($errores) { flash('error', implode(' ', $errores)); header('Location: editar.php?id='.$id); exit; }
$nuevaFoto = null;
try {
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) $nuevaFoto = save_photo($_FILES['foto']);
    $foto = $nuevaFoto ?: $actual['foto'];
    $update = $pdo->prepare("UPDATE contactos SET nombre=:nombre, apellido=:apellido, telefono=:telefono, foto=:foto, email=:email, direccion=:direccion, notas=:notas WHERE id=:id");
    $update->execute(['nombre'=>$nombre,'apellido'=>$apellido,'telefono'=>$telefono,'foto'=>$foto,'email'=>$email ?: null,'direccion'=>$direccion ?: null,'notas'=>$notas ?: null,'id'=>$id]);
    if ($nuevaFoto) delete_photo($actual['foto']);
    flash('success', 'El contacto se actualizó correctamente.');
    header('Location: ver.php?id='.$id); exit;
} catch (Throwable $e) {
    if ($nuevaFoto) delete_photo($nuevaFoto);
    error_log($e->getMessage());
    flash('error', 'No fue posible actualizar el contacto.');
    header('Location: editar.php?id='.$id); exit;
}
