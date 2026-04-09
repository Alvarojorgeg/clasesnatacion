<?php
// Configuración global del sitio

$host = $_SERVER['HTTP_HOST'];

if ($host === 'localhost') {
    // entorno local
    $base_url = 'http://localhost/clasesnatacion';
} else {
    // entorno en producción
    $base_url = 'https://clasesnatacion.es';
}
?>
