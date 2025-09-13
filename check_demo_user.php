<?php
// Check demo user setup
require_once 'config/database.php';

echo "<h2>Demo User Check</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        echo "<p style='color: red;'>❌ Database connection failed!</p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
    
    // Check if demo user exists
    $query = "SELECT * FROM users WHERE username = 'demo_user'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch();
        echo "<p style='color: green;'>✅ Demo user exists!</p>";
        echo "<pre>User data: " . print_r($user, true) . "</pre>";
        
        // Test password
        $testPassword = 'password123';
        if (password_verify($testPassword, $user['password'])) {
            echo "<p style='color: green;'>✅ Password verification successful!</p>";
        } else {
            echo "<p style='color: red;'>❌ Password verification failed!</p>";
            echo "<p>This might be because the password hash is incorrect.</p>";
            
            // Create correct password hash
            $correctHash = password_hash($testPassword, PASSWORD_DEFAULT);
            echo "<p>Correct hash should be: $correctHash</p>";
            
            // Update the password
            $updateQuery = "UPDATE users SET password = :password WHERE username = 'demo_user'";
            $updateStmt = $db->prepare($updateQuery);
            $updateStmt->bindParam(':password', $correctHash);
            
            if ($updateStmt->execute()) {
                echo "<p style='color: green;'>✅ Password updated successfully!</p>";
            } else {
                echo "<p style='color: red;'>❌ Failed to update password!</p>";
            }
        }
        
    } else {
        echo "<p style='color: red;'>❌ Demo user not found!</p>";
        echo "<p>Creating demo user...</p>";
        
        // Create demo user
        $username = 'demo_user';
        $email = 'demo@example.com';
        $password = password_hash('password123', PASSWORD_DEFAULT);
        $full_name = 'Demo User';
        
        $insertQuery = "INSERT INTO users (username, email, password, full_name) VALUES (:username, :email, :password, :full_name)";
        $insertStmt = $db->prepare($insertQuery);
        $insertStmt->bindParam(':username', $username);
        $insertStmt->bindParam(':email', $email);
        $insertStmt->bindParam(':password', $password);
        $insertStmt->bindParam(':full_name', $full_name);
        
        if ($insertStmt->execute()) {
            echo "<p style='color: green;'>✅ Demo user created successfully!</p>";
        } else {
            echo "<p style='color: red;'>❌ Failed to create demo user!</p>";
        }
    }
    
    // Show all users
    echo "<hr><h3>All Users in Database:</h3>";
    $query = "SELECT id, username, email, full_name, created_at FROM users ORDER BY id";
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
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
