<?php
require_once 'includes/config.php';

echo "<h1>Test Page - Database Connection</h1>";

// Test database connection
try {
    $stmt = $pdo->query("SELECT 1");
    echo "<p style='color: green;'><strong>✓ Database Connection: SUCCESS</strong></p>";
    
    // Check if database exists
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "<p style='color: green;'><strong>✓ Database Tables Found: " . count($tables) . "</strong></p>";
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: red;'><strong>✗ No tables found in database!</strong></p>";
    }
    
} catch(PDOException $e) {
    echo "<p style='color: red;'><strong>✗ Database Error: " . $e->getMessage() . "</strong></p>";
}

// Test session
echo "<h2>Session Test</h2>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session Status: " . session_status() . " (2 = active)</p>";

// Test PHP Info
echo "<h2>PHP Information</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>PDO Available: " . (extension_loaded('pdo_mysql') ? 'Yes' : 'No') . "</p>";

// Test file paths
echo "<h2>File Paths</h2>";
echo "<p>Current Directory: " . __DIR__ . "</p>";
echo "<p>Config File: " . file_exists('includes/config.php') ? 'Exists' : 'Missing' . "</p>";
?> 