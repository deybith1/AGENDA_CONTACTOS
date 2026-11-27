<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax']);
    session_start();
}
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function flash(string $key, ?string $value = null): ?string {
    if ($value !== null) { $_SESSION['flash'][$key] = $value; return null; }
    $message = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $message;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void {
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(403); exit('Solicitud no válida. Recarga la página e inténtalo de nuevo.');
    }
}
function save_photo(array $file): string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new RuntimeException('Error al subir la fotografía.');
    if (($file['size'] ?? 0) > 5 * 1024 * 1024) throw new RuntimeException('La fotografía supera el límite de 5 MB.');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    if (!isset($allowed[$mime])) throw new RuntimeException('Formato de imagen no permitido. Usa JPG, PNG o WEBP.');
    $name = bin2hex(random_bytes(16)).'.'.$allowed[$mime];
    $destination = __DIR__.'/../archivos/'.$name;
    if (!move_uploaded_file($file['tmp_name'], $destination)) throw new RuntimeException('No se pudo guardar la fotografía.');
    return $name;
}
function delete_photo(?string $name): void {
    if (!$name) return;
    $path = __DIR__.'/../archivos/'.basename($name);
    if (is_file($path)) unlink($path);
}
function photo_url(?string $name): string {
    if (!$name || !is_file(__DIR__.'/../archivos/'.basename($name))) return 'assets/avatar-default.svg';
    return 'archivos/'.rawurlencode(basename($name));
}
