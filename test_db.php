<?php
require_once __DIR__ . '/conexion.php';
echo "✅ Conexión OK a la BD '{$conn->query("select database()")->fetch_row()[0]}'";