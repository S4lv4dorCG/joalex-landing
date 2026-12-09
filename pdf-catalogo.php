<?php
/**
 * pdf-catalogo.php
 * Sirve catálogos PDF verificando existencia real en disco.
 * Evita que LiteSpeed/HostGator sirva archivos eliminados desde caché.
 *
 * Uso: pdf-catalogo.php?file=catalogo-1.pdf
 */

// Solo permitir archivos de catálogo (seguridad)
$allowed = ['catalogo-1.pdf', 'catalogo-2.pdf', 'catalogo-3.pdf'];
$requested = isset($_GET['file']) ? basename($_GET['file']) : '';

if (!in_array($requested, $allowed, true)) {
    http_response_code(403);
    exit;
}

$path = __DIR__ . '/' . $requested;

// Verificar existencia real en disco (no caché)
if (!file_exists($path)) {
    http_response_code(404);
    exit;
}

// Servir el PDF sin caché para que cambios sean inmediatos
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $requested . '"');
header('Content-Length: ' . filesize($path));
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
readfile($path);
exit;
