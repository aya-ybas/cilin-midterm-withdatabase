<?php
// Test login functionality
require_once 'config/database.php';

echo "<h2>Login Test</h2>";

// Test with demo user
$testUsername = 'demo_user';
$testPassword = 'password123';

echo "<h3>Testing with demo user:</h3>";
echo "<p><strong>Username:</strong> $testUsername</p>";
echo "<p><strong>Password:</strong> $testPassword</p>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        echo "<p style='color: red;'>❌ Database connection failed!</p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
    
    // Check if demo user exists
    $query = "SELECT id, username, email, password, full_name FROM users WHERE username = :username";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $testUsername);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch();
        echo "<p style='color: green;'>✅ Demo user found!</p>";
        echo "<pre>User data: " . print_r($user, true) . "</pre>";
        
        // Test password verification
        if (password_verify($testPassword, $user['password'])) {
            echo "<p style='color: green;'>✅ Password verification successful!</p>";
        } else {
            echo "<p style='color: red;'>❌ Password verification failed!</p>";
            echo "<p>Stored hash: " . $user['password'] . "</p>";
            echo "<p>Test password: $testPassword</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Demo user not found!</p>";
        
        // Show all users
        $query = "SELECT id, username, email, full_name FROM users";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $users = $stmt->fetchAll();
        
        echo "<h3>All users in database:</h3>";
        if (count($users) > 0) {
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Full Name</th></tr>";
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>" . $user['id'] . "</td>";
                echo "<td>" . $user['username'] . "</td>";
                echo "<td>" . $user['email'] . "</td>";
                echo "<td>" . $user['full_name'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No users found in database.</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Test Login API</h3>";
echo "<button onclick='testLoginAPI()'>Test Login API</button>";
echo "<div id='api-result'></div>";

?>

<script>
async function testLoginAPI() {
    const resultDiv = document.getElementById('api-result');
    resultDiv.innerHTML = '<p>Testing login API...</p>';
    
    try {
        const response = await fetch('auth/login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                username: 'demo_user',
                password: 'password123'
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            resultDiv.innerHTML = `
                <p style='color: green;'>✅ Login API successful!</p>
                <pre>${JSON.stringify(data, null, 2)}</pre>
            `;
        } else {
            resultDiv.innerHTML = `
                <p style='color: red;'>❌ Login API failed: ${data.message}</p>
                <pre>${JSON.stringify(data, null, 2)}</pre>
            `;
        }
    } catch (error) {
        resultDiv.innerHTML = `
            <p style='color: red;'>❌ API Error: ${error.message}</p>
        `;
    }
}
</script>
