<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT foto FROM contactos WHERE id = :id");
$stmt->execute(['id'=>$id ?: 0]);
$contacto = $stmt->fetch();
if (!$contacto) { flash('error', 'El contacto no existe.'); header('Location: index.php'); exit; }
try {
    $delete = $pdo->prepare("DELETE FROM contactos WHERE id = :id");
    $delete->execute(['id'=>$id]);
    delete_photo($contacto['foto']);
    flash('success', 'El contacto se eliminó correctamente.');
} catch (Throwable $e) {
    error_log($e->getMessage());
    flash('error', 'No fue posible eliminar el contacto.');
}
header('Location: index.php'); exit;
