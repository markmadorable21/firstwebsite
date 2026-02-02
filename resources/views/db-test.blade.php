<?php
// Test direct MySQL connection
$host = '127.0.0.1';
$port = 3307;
$username = 'root';
$password = '';

echo "Testing MySQL connection on port $port...<br>";

try {
    $conn = new mysqli($host, $username, $password, '', $port);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    echo "✅ MySQL connected successfully!<br>";
    
    // Test if database exists
    $db_name = "your_database_name"; // Replace with your actual DB name
    $result = $conn->query("SHOW DATABASES LIKE '$db_name'");
    if ($result->num_rows > 0) {
        echo "✅ Database '$db_name' exists!<br>";
    } else {
        echo "❌ Database '$db_name' NOT found!<br>";
    }
    
    $conn->close();
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>