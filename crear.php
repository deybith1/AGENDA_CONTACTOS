<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Nuevo contacto';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">AGENDA PERSONAL</p><h1>Nuevo contacto</h1><p class="muted">Completa la información para agregarlo a tu agenda.</p></div><a class="btn btn-light" href="index.php">← Volver</a></section>
<?php if ($mensaje = flash('error')): ?><div class="alert error"><?= e($mensaje) ?></div><?php endif; ?>
<form class="form-card" method="post" action="guardar.php" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <?php require __DIR__ . '/includes/contact_fields.php'; ?>
  <div class="form-actions"><a class="btn btn-light" href="index.php">Cancelar</a><button class="btn btn-primary" type="submit">Guardar contacto</button></div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
