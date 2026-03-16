<?php
// conexion.php

// Muestra errores (útil sólo mientras depuras; quítalo en producción)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$usuario = 'root';      // en XAMPP por defecto
$password = '';         // en XAMPP por defecto está vacío
$bd = 'cuestionario2';   // <- OJO: singular, como indicaste

// Crea la conexión
$conn = new mysqli($host, $usuario, $password, $bd);

// Configura charset
$conn->set_charset('utf8mb4');

// Opcional: verifica que la conexión esté operativa
// (si hay problema, lanzará excepción por MYSQLI_REPORT_STRICT)