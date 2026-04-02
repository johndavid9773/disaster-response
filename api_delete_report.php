<?php
require_once 'config.php';
require_once 'includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_id = $_POST['report_id'] ?? '';
    
    if (empty($report_id)) {
        redirect('admin_dashboard.php?error=Invalid report ID');
    }
    
    try {
        // First get media path so we can delete the file from the server
        $stmt = $pdo->prepare("SELECT media_path FROM reports WHERE id = ?");
        $stmt->execute([$report_id]);
        $report = $stmt->fetch();
        
        if ($report && $report['media_path']) {
            $file_path = __DIR__ . '/' . $report['media_path'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        $stmt = $pdo->prepare("DELETE FROM reports WHERE id = ?");
        $stmt->execute([$report_id]);
        
        redirect('admin_dashboard.php?success=Report deleted');
    } catch (\PDOException $e) {
        redirect('admin_dashboard.php?error=Database error');
    }
}
?>
