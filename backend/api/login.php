<?php
// Set headers first
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include config
include 'config.php';

// Log the request for debugging
error_log("Login request received: " . file_get_contents('php://input'));

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get JSON input
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Check if JSON is valid
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON data');
        }
        
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';
        
        // Validate input
        if (empty($email) || empty($password)) {
            throw new Exception('Email and password are required');
        }
        
        // Database operations
        $conn = getDBConnection();
        
        // Check if user exists
        $stmt = $conn->prepare("SELECT id, name, email, phone, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Remove password from user data before sending to frontend
                unset($user['password']);
                
                echo json_encode([
                    'success' => true, 
                    'message' => 'Login successful!',
                    'user' => $user
                ]);
            } else {
                throw new Exception('Invalid password');
            }
        } else {
            throw new Exception('User not found');
        }
        
        $stmt->close();
        $conn->close();
    } else {
        throw new Exception('Invalid request method. Use POST.');
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
}
?>