<?php
session_start();
// Tell the browser we are sending JSON data back
header('Content-Type: application/json');

// 1. Security check: Ensure the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access.']);
    exit;
}

// 2. Connect to the database
require_once 'includes/config.php';

// 3. Process the POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sanitize the inputs to prevent basic injection
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = trim($_POST['role']);

    // Double-check validation on the backend
    if (empty($name) || empty($email)) {
        echo json_encode(['status' => 'error', 'message' => 'Name and email are required.']);
        exit;
    }

    // 4. Check if the email is already registered
    $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $result = $checkEmail->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'This email address is already in use.']);
        exit;
    }
    $checkEmail->close();

    // 5. Insert the new user using Prepared Statements (Highly secure)
    $stmt = $conn->prepare("INSERT INTO users (name, email, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $role);

    if ($stmt->execute()) {
        // Success! Send a positive response back to the AJAX script
        echo json_encode(['status' => 'success', 'message' => 'User added successfully.']);
    } else {
        // Something went wrong with the database
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    // If someone tries to visit add_user.php directly via their browser URL
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>