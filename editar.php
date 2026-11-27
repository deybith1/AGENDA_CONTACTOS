<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM contactos WHERE id = :id");
$stmt->execute(['id'=>$id ?: 0]);
$contacto = $stmt->fetch();
if (!$contacto) { http_response_code(404); exit('Contacto no encontrado.'); }
$pageTitle = 'Editar contacto';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">AGENDA PERSONAL</p><h1>Editar contacto</h1><p class="muted">Actualiza los datos de <?= e($contacto['nombre']) ?>.</p></div><a class="btn btn-light" href="index.php">← Volver</a></section>
<?php if ($mensaje = flash('error')): ?><div class="alert error"><?= e($mensaje) ?></div><?php endif; ?>
<form class="form-card" method="post" action="actualizar.php" enctype="multipart/form-data">
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$contacto['id'] ?>">
  <?php require __DIR__ . '/includes/contact_fields.php'; ?>
  <div class="form-actions"><a class="btn btn-light" href="ver.php?id=<?= (int)$contacto['id'] ?>">Cancelar</a><button class="btn btn-primary" type="submit">Guardar cambios</button></div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
