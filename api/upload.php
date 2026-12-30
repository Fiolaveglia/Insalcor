<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

if (request_method() !== 'POST') {
    json_error('Método no permitido', 405);
}

require_auth();
// Si el envío supera el máximo del servidor, PHP descarta todo (también el
// token) y el aviso que salía era "CSRF inválido".
if (!$_POST && !$_FILES && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    json_error('El archivo es demasiado pesado. Las imágenes pueden pesar hasta 5 MB.', 413);
}
require_csrf($_POST);

if (in_array($_FILES['file']['error'] ?? 0, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
    json_error('El archivo es demasiado pesado para el servidor (máximo ' . ini_get('upload_max_filesize') . ').', 413);
}
if (empty($_FILES['file']) || !is_uploaded_file($_FILES['file']['tmp_name'])) {
    json_error('Archivo requerido');
}

/** Guarda al lado del original una copia .webp de hasta 1000 px de ancho. */
function crear_webp(string $origen, string $ext): void
{
    $dim = @getimagesize($origen);
    // Fotos enormes: abrirlas podría agotar la memoria del servidor.
    if (!$dim || $dim[0] * $dim[1] > 16000000) {
        return;
    }
    $img = $ext === 'png' ? @imagecreatefrompng($origen) : @imagecreatefromjpeg($origen);
    if (!$img) {
        return;
    }
    // Las fotos de celular guardan el giro en EXIF, que el .webp no conserva.
    if ($ext === 'jpg' && function_exists('exif_read_data')) {
        $giro = [3 => 180, 6 => -90, 8 => 90][(int) ((@exif_read_data($origen))['Orientation'] ?? 1)] ?? 0;
        if ($giro !== 0) {
            $img = imagerotate($img, $giro, 0) ?: $img;
        }
    }
    imagepalettetotruecolor($img);
    if (imagesx($img) > 1000) {
        $img = imagescale($img, 1000) ?: $img;
    }
    imagealphablending($img, false);
    imagesavealpha($img, true);
    $webp = preg_replace('/\.\w+$/', '.webp', $origen);
    if (!@imagewebp($img, $webp, 82) || filesize($webp) >= filesize($origen)) {
        @unlink($webp);
    }
}

$file = $_FILES['file'];
if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    json_error('Error al subir el archivo');
}

$maxBytes = 5 * 1024 * 1024;
if (($file['size'] ?? 0) > $maxBytes) {
    json_error('El archivo supera el límite de 5MB');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']) ?: '';
$allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    'image/gif' => 'gif',
    'application/pdf' => 'pdf',
];

if (!isset($allowed[$mime])) {
    json_error('Tipo de archivo no permitido: se aceptan imágenes JPG, PNG, WEBP o GIF, y fichas en PDF.');
}

$ext = $allowed[$mime];
$subdir = $ext === 'pdf' ? 'docs' : 'images';
$uploadDir = root_path() . '/uploads/' . $subdir;
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$name = bin2hex(random_bytes(16)) . '.' . $ext;
$dest = $uploadDir . '/' . $name;
if (!move_uploaded_file($file['tmp_name'], $dest)) {
    json_error('No se pudo guardar el archivo', 500);
}

// Versión liviana para el sitio (la usa asset_foto() en inc/public.php). Si el
// servidor no tiene GD con WebP, o algo falla, se muestra el original.
if (in_array($ext, ['jpg', 'png'], true) && function_exists('imagewebp')) {
    crear_webp($dest, $ext);
}

$url = 'uploads/' . $subdir . '/' . $name;
json_response(['ok' => true, 'url' => $url, 'mime' => $mime]);
