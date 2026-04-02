<?php
require 'config.php';

if (!isLoggedIn('admin')) {
    redirect('admin_login.php');
}

if ($_POST && isset($_POST['complaint_id'])) {
    $id = (int)$_POST['complaint_id'];
    
    if (isset($_POST['verify'])) {
        $stmt = $pdo->prepare("UPDATE complaints SET status = 'Verified' WHERE id = ?");
        $stmt->execute([$id]);
    } elseif (isset($_POST['resolve'])) {
        $stmt = $pdo->prepare("UPDATE complaints SET status = 'Resolved' WHERE id = ?");
        $stmt->execute([$id]);
    } elseif (isset($_POST['delete'])) {
        // Delete complaint and proof
        $stmt = $pdo->prepare("SELECT proof FROM complaints WHERE id = ?");
        $stmt->execute([$id]);
        $complaint = $stmt->fetch();
        if ($complaint['proof'] && file_exists($complaint['proof'])) {
            unlink($complaint['proof']);
        }
        $stmt = $pdo->prepare("DELETE FROM complaints WHERE id = ?");
        $stmt->execute([$id]);
    }
    
    redirect('admin_dashboard.php');
} else {
    redirect('admin_dashboard.php');
}
?>

