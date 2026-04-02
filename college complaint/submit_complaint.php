<?php
require 'config.php';

if (!isLoggedIn('student')) {
    redirect('login.php');
}

$success = $error = '';

if ($_POST) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    if (empty($title) || empty($description)) {
        $error = 'Title and description required.';
    } else {
        $target_dir = "uploads/";
        $proof_path = '';
        
        if (isset($_FILES['proof']) && $_FILES['proof']['error'] == 0) {
            $file_extension = strtolower(pathinfo($_FILES['proof']['name'], PATHINFO_EXTENSION));
            if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'pdf'])) {
                $target_file = $target_dir . uniqid() . '_' . basename($_FILES['proof']['name']);
                if (move_uploaded_file($_FILES['proof']['tmp_name'], $target_file)) {
                    $proof_path = $target_file;
                } else {
                    $error = 'Failed to upload proof.';
                }
            } else {
                $error = 'Only JPG, PNG, PDF allowed.';
            }
        } else {
            $error = 'Proof upload required.';
        }
        
        if (!$error) {
            // Check if already has pending complaint (prevent multiple)
            $stmt = $pdo->prepare("SELECT id FROM complaints WHERE student_id = ? AND status = 'Pending'");
            $stmt->execute([$_SESSION['student_id']]);
            if ($stmt->fetch()) {
                $error = 'You already have a pending complaint. Wait for resolution.';
            } else {
                $stmt = $pdo->prepare("INSERT INTO complaints (student_id, title, description, proof) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$_SESSION['student_id'], $title, $description, $proof_path])) {
                    $success = 'Complaint submitted successfully!';
                } else {
                    $error = 'Failed to submit complaint.';
                    // Delete uploaded file if error
                    if ($proof_path && file_exists($proof_path)) unlink($proof_path);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Complaint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Dashboard</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">My Complaints</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Submit New Complaint</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?> <a href="dashboard.php">View all</a></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" id="complaintForm">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" name="title" required maxlength="200">
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="5" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Proof (Image/PDF)</label>
                <input type="file" class="form-control" name="proof" accept="image/*,application/pdf" required>
                <img id="proofPreview" class="mt-2 img-thumbnail" style="display:none; max-width:200px;" alt="Preview">
            </div>
            <button type="submit" class="btn btn-success w-100">Submit Complaint</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        document.getElementById('proof').addEventListener('change', function() {
            previewFile(this, 'proofPreview');
        });
    </script>
</body>
</html>

