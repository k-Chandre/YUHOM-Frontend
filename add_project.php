<?php
session_start();
header('Content-Type: application/json');

// Security check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access.']);
    exit;
}

require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $status = trim($_POST['status']);
    
    if (empty($title) || empty($description)) {
        echo json_encode(['status' => 'error', 'message' => 'Title and description are required.']);
        exit;
    }

    // --- MULTIPLE FILE UPLOAD LOGIC ---
    $uploadedPaths = []; // Array to hold our saved image paths
    $uploadDir = 'uploads/';
    
    // Check if the uploads folder exists, if not, create it
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Check if any files were uploaded
    if (!empty($_FILES['images']['name'][0])) {
        $fileCount = count($_FILES['images']['name']);
        
        // Loop through each uploaded file
        for ($i = 0; $i < $fileCount; $i++) {
            $fileName = basename($_FILES['images']['name'][$i]);
            $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
            
            // Validate file type
            if (in_array($fileType, $allowedTypes)) {
                // Create a unique name for every single image
                $newFileName = uniqid('proj_') . '_' . $i . '.' . $fileType;
                $targetFilePath = $uploadDir . $newFileName;
                
                // Move the file and save the path to our array
                if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $targetFilePath)) {
                    $uploadedPaths[] = $targetFilePath;
                }
            }
        }
    }

    // Convert the array of paths into a single comma-separated string for the database
    $imagePathsString = implode(',', $uploadedPaths);

    // --- DATABASE INSERTION ---
    $stmt = $conn->prepare("INSERT INTO projects (title, description, status, image_paths) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $description, $status, $imagePathsString);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Project added successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}?>