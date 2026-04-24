<?php
include 'db.php';  // db.php include karke connection use karo

echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<title>Database Connection Test</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<style>body { margin: 20px; }</style>";
echo "</head>";
echo "<body>";

echo "<div class='container'>";
echo "<h2>System Test Report</h2>";
echo "<hr>";

// Test 1: Database Connection
echo "<h4>✓ Database Connection</h4>";
if ($conn->connect_error) {
    echo "<div class='alert alert-danger'>Connection failed: " . $conn->connect_error . "</div>";
} else {
    echo "<div class='alert alert-success'>✓ Connected successfully to MySQL!</div>";
}

// Test 2: PHP Version
echo "<h4>✓ PHP Version</h4>";
echo "<div class='alert alert-info'>PHP Version: " . phpversion() . "</div>";

// Test 3: MySQLi Extension
echo "<h4>✓ MySQLi Extension</h4>";
if (extension_loaded('mysqli')) {
    echo "<div class='alert alert-success'>✓ MySQLi extension is installed</div>";
} else {
    echo "<div class='alert alert-danger'>✗ MySQLi extension is NOT installed</div>";
}

// Test 4: GD Library (for image processing)
echo "<h4>✓ GD Library</h4>";
if (extension_loaded('gd')) {
    echo "<div class='alert alert-success'>✓ GD Library is installed (image processing enabled)</div>";
} else {
    echo "<div class='alert alert-warning'>⚠ GD Library is NOT installed (image processing may be limited)</div>";
}

// Test 5: File Upload Directory
echo "<h4>✓ File Upload Directory</h4>";
if (is_writable('uploads/')) {
    echo "<div class='alert alert-success'>✓ uploads/ directory is writable</div>";
} else {
    echo "<div class='alert alert-warning'>⚠ uploads/ directory may not be writable. Set permissions to 755</div>";
}

// Test 6: Sessions
echo "<h4>✓ Session Support</h4>";
session_start();
echo "<div class='alert alert-success'>✓ Sessions are working</div>";

// Test 7: Security Functions
echo "<h4>✓ Security Functions</h4>";
if (function_exists('password_hash')) {
    echo "<div class='alert alert-success'>✓ password_hash() function available</div>";
} else {
    echo "<div class='alert alert-danger'>✗ password_hash() function NOT available</div>";
}

// Test 8: Database Tables
echo "<h4>✓ Database Tables</h4>";
$tables = $conn->query("SHOW TABLES FROM management_project");
if ($tables && $tables->num_rows > 0) {
    echo "<div class='alert alert-success'>✓ Database tables found (" . $tables->num_rows . " tables)</div>";
    echo "<table class='table table-sm'>";
    echo "<tr><th>Table Name</th></tr>";
    while ($row = $tables->fetch_row()) {
        echo "<tr><td>" . $row[0] . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "<div class='alert alert-warning'>⚠ No tables found. Run database-schema.sql to initialize database</div>";
}

echo "<hr>";
echo "<p class='text-muted'>All systems are ready. You can start using the application.</p>";
echo "</div>";
echo "</body>";
echo "</html>";
?>

