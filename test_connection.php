<?php
// Test database connection and registration
require_once 'config/database.php';

echo "<h2>Database Connection Test</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p style='color: green;'>✅ Database connection successful!</p>";
        
        // Test if users table exists
        $query = "SHOW TABLES LIKE 'users'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>✅ Users table exists!</p>";
            
            // Check table structure
            $query = "DESCRIBE users";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $columns = $stmt->fetchAll();
            
            echo "<h3>Users table structure:</h3>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
            foreach ($columns as $column) {
                echo "<tr>";
                echo "<td>" . $column['Field'] . "</td>";
                echo "<td>" . $column['Type'] . "</td>";
                echo "<td>" . $column['Null'] . "</td>";
                echo "<td>" . $column['Key'] . "</td>";
                echo "<td>" . $column['Default'] . "</td>";
                echo "<td>" . $column['Extra'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // Test insert
            echo "<h3>Testing user insertion...</h3>";
            $test_username = 'test_user_' . time();
            $test_email = 'test' . time() . '@example.com';
            $test_password = password_hash('test123', PASSWORD_DEFAULT);
            $test_fullname = 'Test User';
            
            $query = "INSERT INTO users (username, email, password, full_name) VALUES (:username, :email, :password, :full_name)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':username', $test_username);
            $stmt->bindParam(':email', $test_email);
            $stmt->bindParam(':password', $test_password);
            $stmt->bindParam(':full_name', $test_fullname);
            
            if ($stmt->execute()) {
                $user_id = $db->lastInsertId();
                echo "<p style='color: green;'>✅ Test user inserted successfully! ID: " . $user_id . "</p>";
                
                // Clean up test user
                $query = "DELETE FROM users WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $user_id);
                $stmt->execute();
                echo "<p style='color: blue;'>🧹 Test user cleaned up</p>";
            } else {
                echo "<p style='color: red;'>❌ Failed to insert test user</p>";
                print_r($stmt->errorInfo());
            }
            
        } else {
            echo "<p style='color: red;'>❌ Users table does not exist!</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Database connection failed!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>PHP Info:</h3>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>PDO Available: " . (extension_loaded('pdo') ? 'Yes' : 'No') . "</p>";
echo "<p>PDO MySQL Available: " . (extension_loaded('pdo_mysql') ? 'Yes' : 'No') . "</p>";
?>
