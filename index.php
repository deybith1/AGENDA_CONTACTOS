<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$q = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM contactos";
$params = [];

if ($q !== '') {
    $sql .= " WHERE nombre LIKE :q1 OR apellido LIKE :q2 OR telefono LIKE :q3 OR email LIKE :q4";

    $busqueda = "%{$q}%";

    $params = [
        'q1' => $busqueda,
        'q2' => $busqueda,
        'q3' => $busqueda,
        'q4' => $busqueda
    ];
}

$sql .= " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$contactos = $stmt->fetchAll();

$pageTitle = 'Mis contactos';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
  <div><p class="eyebrow">TU AGENDA PERSONAL</p><h1>Contactos</h1><p class="muted">Administra y mantén organizada tu información.</p></div>
  <a class="btn btn-primary" href="crear.php">＋ Nuevo contacto</a>
</section>
<form class="search-form" method="get" action="index.php">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar por nombre, teléfono o correo..." aria-label="Buscar contactos">
  <button class="btn btn-dark" type="submit">Buscar</button>
  <?php if ($q !== ''): ?><a class="btn btn-light" href="index.php">Limpiar</a><?php endif; ?>
</form>
<?php if ($mensaje = flash('success')): ?><div class="alert success"><?= e($mensaje) ?></div><?php endif; ?>
<?php if ($mensaje = flash('error')): ?><div class="alert error"><?= e($mensaje) ?></div><?php endif; ?>
<div class="section-meta"><strong><?= count($contactos) ?> contacto(s)</strong><?php if ($q !== ''): ?><span class="muted">Resultados para “<?= e($q) ?>”</span><?php endif; ?></div>
<?php if (!$contactos): ?>
  <div class="empty-state"><div class="empty-icon">♡</div><h2>No hay contactos todavía</h2><p class="muted"><?= $q !== '' ? 'No encontramos coincidencias. Prueba con otra búsqueda.' : 'Agrega tu primer contacto para comenzar tu agenda.' ?></p><a class="btn btn-primary" href="crear.php">Agregar contacto</a></div>
<?php else: ?>
<div class="contact-grid">
<?php foreach ($contactos as $contacto): ?>
  <article class="contact-card">
    <img class="avatar" src="<?= e(photo_url($contacto['foto'])) ?>" alt="Fotografía de <?= e($contacto['nombre']) ?>">
    <div class="contact-info"><h2><?= e($contacto['nombre'] . ' ' . $contacto['apellido']) ?></h2><p><?= e($contacto['telefono']) ?></p><p class="muted"><?= e($contacto['email'] ?: 'Sin correo electrónico') ?></p></div>
    <div class="card-actions"><a href="ver.php?id=<?= (int)$contacto['id'] ?>">Ver</a><a href="editar.php?id=<?= (int)$contacto['id'] ?>">Editar</a><form method="post" action="eliminar.php" onsubmit="return confirm('¿Seguro que deseas eliminar este contacto?');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$contacto['id'] ?>"><button class="link-danger" type="submit">Eliminar</button></form></div>
  </article>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
