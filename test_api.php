<?php
// Test the registration API endpoint directly
header('Content-Type: application/json');

// Simulate a POST request to the registration endpoint
$_SERVER['REQUEST_METHOD'] = 'POST';

// Test data
$testData = [
    'username' => 'apitest_' . time(),
    'email' => 'apitest' . time() . '@example.com',
    'password' => 'test123456',
    'full_name' => 'API Test User'
];

// Simulate the JSON input
$jsonInput = json_encode($testData);

echo "<h2>API Registration Test</h2>";
echo "<h3>Test Data:</h3>";
echo "<pre>" . print_r($testData, true) . "</pre>";

echo "<h3>JSON Input:</h3>";
echo "<pre>" . $jsonInput . "</pre>";

// Capture the output
ob_start();

// Simulate file_get_contents('php://input')
$GLOBALS['test_input'] = $jsonInput;

// Override file_get_contents for testing
function test_file_get_contents($filename) {
    if ($filename === 'php://input') {
        return $GLOBALS['test_input'];
    }
    return file_get_contents($filename);
}

// Include the registration file
include 'auth/register.php';

$output = ob_get_clean();

echo "<h3>API Response:</h3>";
echo "<pre>" . $output . "</pre>";

// Parse the response
$response = json_decode($output, true);
if ($response) {
    echo "<h3>Parsed Response:</h3>";
    echo "<pre>" . print_r($response, true) . "</pre>";
    
    if ($response['success']) {
        echo "<p style='color: green;'>✅ Registration API test successful!</p>";
    } else {
        echo "<p style='color: red;'>❌ Registration API test failed: " . $response['message'] . "</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Invalid JSON response</p>";
}
?>
