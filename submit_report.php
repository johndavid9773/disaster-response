<?php
require_once 'config.php';
require_once 'includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $type = sanitizeInput($_POST['type'] ?? '');
    $severity = sanitizeInput($_POST['severity'] ?? '');
    $location_lat = $_POST['location_lat'] ?? '';
    $location_lng = $_POST['location_lng'] ?? '';
    $address = sanitizeInput($_POST['address'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    
    // Validate required fields
    if (empty($type) || empty($severity) || empty($location_lat) || empty($location_lng) || empty($description)) {
        redirect('dashboard.php?error=' . urlencode('Please fill in all required fields and pin a location on the map.'));
        exit();
    }
    
    $media_path = null;
    
    // Handle File Upload Securely
    if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_tmp = $_FILES['media']['tmp_name'];
        $file_name = basename($_FILES['media']['name']);
        
        // Basic MIME type checking
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file_tmp);
        finfo_close($finfo);
        
        $allowed_mimes = [
            'image/jpeg', 'image/png', 'image/gif', 
            'video/mp4', 'video/webm', 'video/ogg'
        ];
        
        if (in_array($mime_type, $allowed_mimes)) {
            // Generate unique filename to prevent overwriting and traversal attacks
            $extension = pathinfo($file_name, PATHINFO_EXTENSION);
            $unique_name = uniqid('dr_', true) . '.' . strtolower($extension);
            $target_file = $upload_dir . $unique_name;
            
            if (move_uploaded_file($file_tmp, $target_file)) {
                $media_path = 'uploads/' . $unique_name;
            }
        } else {
            redirect('dashboard.php?error=' . urlencode('Invalid file type. Only JPG, PNG, GIF, and MP4 are allowed.'));
            exit();
        }
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO reports (user_id, type, severity, location_lat, location_lng, address, description, message, media_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $type, $severity, $location_lat, $location_lng, $address, $description, $message, $media_path]);
        
        redirect('dashboard.php?success=1');
    } catch (\PDOException $e) {
        // In real app, log $e->getMessage()
        redirect('dashboard.php?error=' . urlencode('Database error while saving report.'));
    }
} else {
    redirect('dashboard.php');
}
?>
