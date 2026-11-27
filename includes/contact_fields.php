<div class="form-grid">
  <div class="field"><label for="nombre">Nombre <span>*</span></label><input id="nombre" name="nombre" type="text" maxlength="100" required value="<?= e($contacto['nombre'] ?? '') ?>" placeholder="Ej. Ana"></div>
  <div class="field"><label for="apellido">Apellido <span>*</span></label><input id="apellido" name="apellido" type="text" maxlength="100" required value="<?= e($contacto['apellido'] ?? '') ?>" placeholder="Ej. López"></div>
  <div class="field"><label for="telefono">Teléfono <span>*</span></label><input id="telefono" name="telefono" type="tel" maxlength="30" required value="<?= e($contacto['telefono'] ?? '') ?>" placeholder="Ej. 9611234567"></div>
  <div class="field"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" maxlength="150" value="<?= e($contacto['email'] ?? '') ?>" placeholder="correo@ejemplo.com"></div>
  <div class="field full"><label for="direccion">Dirección</label><input id="direccion" name="direccion" type="text" maxlength="255" value="<?= e($contacto['direccion'] ?? '') ?>" placeholder="Calle, número, colonia y ciudad"></div>
  <div class="field full"><label for="notas">Notas</label><textarea id="notas" name="notas" rows="4" maxlength="2000" placeholder="Información adicional..."><?= e($contacto['notas'] ?? '') ?></textarea></div>
  <div class="field full"><label for="foto">Fotografía <?= isset($contacto) ? '(opcional si conservas la actual)' : '<span>*</span>' ?></label>
    <?php if (!empty($contacto['foto'])): ?><div class="current-photo"><img src="<?= e(photo_url($contacto['foto'])) ?>" alt="Foto actual"><span>Fotografía actual</span></div><?php endif; ?>
    <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" <?= isset($contacto) ? '' : 'required' ?>>
    <small>Formatos permitidos: JPG, PNG o WEBP. Tamaño máximo: 5 MB.</small>
  </div>
</div>
