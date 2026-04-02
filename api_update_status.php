<?php
require_once 'config.php';
require_once 'includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_id = $_POST['report_id'] ?? '';
    $status = $_POST['status'] ?? '';
    
    $allowed_statuses = ['Pending', 'Responding', 'Resolved'];
    
    if (empty($report_id) || empty($status) || !in_array($status, $allowed_statuses)) {
        redirect('admin_dashboard.php?error=Invalid parameters');
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE reports SET status = ? WHERE id = ?");
        $stmt->execute([$status, $report_id]);
        
        redirect('admin_dashboard.php?success=Status updated');
    } catch (\PDOException $e) {
        redirect('admin_dashboard.php?error=Database error');
    }
}
?>
