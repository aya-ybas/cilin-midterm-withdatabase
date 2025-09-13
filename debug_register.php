<?php
// Debug registration process
require_once 'config/database.php';

echo "<h2>Registration Debug Test</h2>";

// Test data
$testData = [
    'username' => 'testuser_' . time(),
    'email' => 'test' . time() . '@example.com',
    'password' => 'test123456',
    'full_name' => 'Test User'
];

echo "<h3>Test Data:</h3>";
echo "<pre>" . print_r($testData, true) . "</pre>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        echo "<p style='color: red;'>❌ Database connection failed!</p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
    
    $username = $testData['username'];
    $email = $testData['email'];
    $password = $testData['password'];
    $full_name = $testData['full_name'];
    
    // Check if username or email already exists
    $query = "SELECT id FROM users WHERE username = :username OR email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: orange;'>⚠️ Username or email already exists</p>";
    } else {
        echo "<p style='color: green;'>✅ Username and email are available</p>";
        
        // Hash password and insert user
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        echo "<p>Password hashed: " . substr($hashed_password, 0, 20) . "...</p>";
        
        $query = "INSERT INTO users (username, email, password, full_name) VALUES (:username, :email, :password, :full_name)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':full_name', $full_name);
        
        if ($stmt->execute()) {
            $user_id = $db->lastInsertId();
            echo "<p style='color: green;'>✅ User inserted successfully! ID: " . $user_id . "</p>";
            
            // Verify the user was inserted
            $query = "SELECT * FROM users WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $user_id);
            $stmt->execute();
            $user = $stmt->fetch();
            
            echo "<h3>Inserted User Data:</h3>";
            echo "<pre>" . print_r($user, true) . "</pre>";
            
            // Clean up
            $query = "DELETE FROM users WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $user_id);
            $stmt->execute();
            echo "<p style='color: blue;'>🧹 Test user cleaned up</p>";
            
        } else {
            $errorInfo = $stmt->errorInfo();
            echo "<p style='color: red;'>❌ Insert failed!</p>";
            echo "<pre>Error Info: " . print_r($errorInfo, true) . "</pre>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Exception: " . $e->getMessage() . "</p>";
    echo "<pre>Stack trace: " . $e->getTraceAsString() . "</pre>";
}

echo "<hr>";
echo "<h3>Current Users in Database:</h3>";
try {
    $query = "SELECT id, username, email, full_name, created_at FROM users ORDER BY id DESC LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $users = $stmt->fetchAll();
    
    if (count($users) > 0) {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Full Name</th><th>Created</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['username'] . "</td>";
            echo "<td>" . $user['email'] . "</td>";
            echo "<td>" . $user['full_name'] . "</td>";
            echo "<td>" . $user['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No users found in database.</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error fetching users: " . $e->getMessage() . "</p>";
}
?>
