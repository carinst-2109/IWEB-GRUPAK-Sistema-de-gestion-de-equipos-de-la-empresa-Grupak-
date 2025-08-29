<?php
spl_autoload_register(function ($class) {
    $prefix = 'PhpOffice\\PhpSpreadsheet\\';
    $baseDir = __DIR__ . '/PhpSpreadsheet-master/src/PhpSpreadsheet/';

    // Verificar si la clase usa el prefijo
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // Obtener el nombre relativo de la clase
    $relativeClass = substr($class, $len);

    // Reemplazar los separadores de espacio de nombres por /
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    // Incluir el archivo si existe
    if (file_exists($file)) {
        require $file;
    }
});
