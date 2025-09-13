<?php
// Server and PHP diagnosis
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Server Diagnosis</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .section { margin: 20px 0; padding: 15px; border: 1px solid #ccc; }
        .success { color: green; }
        .error { color: red; }
        .warning { color: orange; }
        .info { color: blue; }
        pre { background: #f5f5f5; padding: 10px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Server Diagnosis</h1>
    
    <div class="section">
        <h2>1. PHP Information</h2>
        <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
        <p><strong>Server Software:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></p>
        <p><strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown'; ?></p>
        <p><strong>Script Path:</strong> <?php echo __FILE__; ?></p>
    </div>
    
    <div class="section">
        <h2>2. PHP Extensions</h2>
        <p><strong>PDO:</strong> <?php echo extension_loaded('pdo') ? '<span class="success">✅ Available</span>' : '<span class="error">❌ Not Available</span>'; ?></p>
        <p><strong>PDO MySQL:</strong> <?php echo extension_loaded('pdo_mysql') ? '<span class="success">✅ Available</span>' : '<span class="error">❌ Not Available</span>'; ?></p>
        <p><strong>JSON:</strong> <?php echo extension_loaded('json') ? '<span class="success">✅ Available</span>' : '<span class="error">❌ Not Available</span>'; ?></p>
        <p><strong>Session:</strong> <?php echo extension_loaded('session') ? '<span class="success">✅ Available</span>' : '<span class="error">❌ Not Available</span>'; ?></p>
    </div>
    
    <div class="section">
        <h2>3. File System Check</h2>
        <?php
        $files = [
            'config/database.php',
            'auth/register.php',
            'auth/login.php',
            'auth/logout.php',
            'auth/check_session.php',
            'api/notes.php',
            'api/user.php'
        ];
        
        foreach ($files as $file) {
            if (file_exists($file)) {
                echo "<p><span class='success'>✅</span> $file exists</p>";
            } else {
                echo "<p><span class='error'>❌</span> $file missing</p>";
            }
        }
        ?>
    </div>
    
    <div class="section">
        <h2>4. Database Connection Test</h2>
        <?php
        try {
            require_once 'config/database.php';
            $database = new Database();
            $db = $database->getConnection();
            
            if ($db) {
                echo "<p class='success'>✅ Database connection successful!</p>";
                
                // Test query
                $query = "SELECT 1 as test";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $result = $stmt->fetch();
                
                if ($result) {
                    echo "<p class='success'>✅ Database query test successful!</p>";
                } else {
                    echo "<p class='error'>❌ Database query test failed!</p>";
                }
                
            } else {
                echo "<p class='error'>❌ Database connection failed!</p>";
            }
        } catch (Exception $e) {
            echo "<p class='error'>❌ Database error: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>
    
    <div class="section">
        <h2>5. Directory Permissions</h2>
        <?php
        $dirs = ['.', 'config', 'auth', 'api'];
        foreach ($dirs as $dir) {
            if (is_dir($dir)) {
                $readable = is_readable($dir) ? '<span class="success">✅</span>' : '<span class="error">❌</span>';
                $writable = is_writable($dir) ? '<span class="success">✅</span>' : '<span class="warning">⚠️</span>';
                echo "<p>$readable $dir (readable) $writable $dir (writable)</p>";
            } else {
                echo "<p><span class='error'>❌</span> $dir (not a directory)</p>";
            }
        }
        ?>
    </div>
    
    <div class="section">
        <h2>6. Session Test</h2>
        <?php
        session_start();
        if (session_status() === PHP_SESSION_ACTIVE) {
            echo "<p class='success'>✅ Sessions are working!</p>";
            echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
            echo "<p><strong>Session Save Path:</strong> " . session_save_path() . "</p>";
        } else {
            echo "<p class='error'>❌ Sessions are not working!</p>";
        }
        ?>
    </div>
    
    <div class="section">
        <h2>7. Quick API Test</h2>
        <button onclick="testAPI()">Test Registration API</button>
        <div id="api-result"></div>
    </div>

    <script>
        async function testAPI() {
            const resultDiv = document.getElementById('api-result');
            resultDiv.innerHTML = '<p class="info">Testing API...</p>';
            
            try {
                const response = await fetch('auth/register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        username: 'test_' + Date.now(),
                        email: 'test' + Date.now() + '@example.com',
                        password: 'test123456',
                        full_name: 'Test User'
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    resultDiv.innerHTML = '<p class="success">✅ API test successful!</p>';
                } else {
                    resultDiv.innerHTML = '<p class="warning">⚠️ API responded with error: ' + data.message + '</p>';
                }
            } catch (error) {
                resultDiv.innerHTML = '<p class="error">❌ API test failed: ' + error.message + '</p>';
            }
        }
    </script>
</body>
</html>
