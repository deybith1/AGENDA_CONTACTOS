<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM contactos WHERE id = :id");
$stmt->execute(['id'=>$id ?: 0]);
$contacto = $stmt->fetch();
if (!$contacto) { http_response_code(404); exit('Contacto no encontrado.'); }
$pageTitle = 'Detalle del contacto';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">AGENDA PERSONAL</p><h1>Detalle del contacto</h1></div><a class="btn btn-light" href="index.php">← Volver a contactos</a></section>
<article class="detail-card">
  <img class="detail-avatar" src="<?= e(photo_url($contacto['foto'])) ?>" alt="Fotografía de <?= e($contacto['nombre']) ?>">
  <div class="detail-content"><h2><?= e($contacto['nombre'].' '.$contacto['apellido']) ?></h2><p class="muted">Contacto #<?= (int)$contacto['id'] ?></p>
  <dl class="detail-list">
    <div><dt>Teléfono</dt><dd><?= e($contacto['telefono']) ?></dd></div>
    <div><dt>Correo electrónico</dt><dd><?= e($contacto['email'] ?: 'No especificado') ?></dd></div>
    <div><dt>Dirección</dt><dd><?= nl2br(e($contacto['direccion'] ?: 'No especificada')) ?></dd></div>
    <div><dt>Notas</dt><dd><?= nl2br(e($contacto['notas'] ?: 'Sin notas')) ?></dd></div>
  </dl>
  <div class="form-actions"><a class="btn btn-primary" href="editar.php?id=<?= (int)$contacto['id'] ?>">Editar contacto</a><form method="post" action="eliminar.php" onsubmit="return confirm('¿Seguro que deseas eliminar este contacto?');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$contacto['id'] ?>"><button class="btn btn-danger" type="submit">Eliminar</button></form></div>
  </div>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
