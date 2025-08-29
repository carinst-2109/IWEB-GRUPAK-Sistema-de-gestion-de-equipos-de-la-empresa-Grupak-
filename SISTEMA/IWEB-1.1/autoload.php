<?php
spl_autoload_register(function ($class) {
    // Configuración para PhpSpreadsheet
    $phpSpreadsheetPrefix = 'PhpOffice\\PhpSpreadsheet\\';
    $phpSpreadsheetBaseDir = __DIR__ . '/PhpSpreadsheet/src/PhpSpreadsheet/';
    
    // Configuración para ZipStream
    $zipStreamPrefix = 'ZipStream\\';
    $zipStreamBaseDir = __DIR__ . '/ZipStream/src/';
    
    // Configuración para Psr/SimpleCache
    $psrPrefix = 'Psr\\SimpleCache\\';
    $psrBaseDir = __DIR__ . '/Psr/SimpleCache/src/';

    if (strncmp($phpSpreadsheetPrefix, $class, strlen($phpSpreadsheetPrefix)) === 0) {
        $relativeClass = substr($class, strlen($phpSpreadsheetPrefix));
        $file = $phpSpreadsheetBaseDir . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require $file;
        }
        return;
    }

    if (strncmp($zipStreamPrefix, $class, strlen($zipStreamPrefix)) === 0) {
        $relativeClass = substr($class, strlen($zipStreamPrefix));
        $file = $zipStreamBaseDir . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require $file;
        }
        return;
    }

    if (strncmp($psrPrefix, $class, strlen($psrPrefix)) === 0) {
        $relativeClass = substr($class, strlen($psrPrefix));
        $file = $psrBaseDir . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require $file;
        }
        return;
    }
});



