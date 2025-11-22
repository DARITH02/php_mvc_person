<?php

require_once __DIR__ . '/vendor/autoload.php'; // Composer autoload
require_once __DIR__ . '/app/Core/Database.php'; // Database class

use App\Core\Database;

// Get PDO connection
$pdo = Database::connect(); // now IDE knows the class

// Load all migration files
$migrationFiles = glob(__DIR__ . '/migrations/*.php');
sort($migrationFiles); // ensure order

foreach ($migrationFiles as $file) {
    require_once $file;

    $className = pathinfo($file, PATHINFO_FILENAME);

    if (class_exists($className)) {
        $migration = new $className();
        $migration->up($pdo);
        echo "Migration {$className} executed.\n";
    } else {
        echo "Migration class {$className} not found in {$file}.\n";
    }
}