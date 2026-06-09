<?php
// Script para crear las tablas de Workia

try {
    // Conectar a MySQL
    $db = new PDO('mysql:host=127.0.0.1;port=3306;dbname=workia', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Leer el archivo SQL
    $sql = file_get_contents(__DIR__ . '/database/setup.sql');
    
    // Remover CREATE DATABASE y USE workia
    $sql = preg_replace('/CREATE DATABASE.*?;/i', '', $sql);
    $sql = preg_replace('/USE workia;/i', '', $sql);
    
    // Dividir en statements individuales
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    // Ejecutar cada statement
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            echo "Ejecutando: " . substr($statement, 0, 50) . "...\n";
            $db->exec($statement);
        }
    }
    
    echo "\n✓ Todas las tablas fueron creadas exitosamente!\n";
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage() . "\n");
}
?>
