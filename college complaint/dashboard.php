<?php
require 'config.php';

if (!isLoggedIn('student')) {
    redirect('login.php');
}

$stmt = $pdo->prepare("SELECT * FROM complaints WHERE student_id = ? ORDER BY submitted_at DESC");
$stmt->execute([$_SESSION['student_id']]);
$complaints = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Dashboard</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <?= $_SESSION['name'] ?></span>
                <a class="nav-link" href="submit_complaint.php">Submit Complaint</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>My Complaints</h2>
        <?php if (empty($complaints)): ?>
            <div class="alert alert-info">No complaints submitted yet. <a href="submit_complaint.php">Submit one</a>.</div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($complaints as $c): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card complaint-card">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($c['title']) ?></h5>
                                <p class="card-text"><?= htmlspecialchars(substr($c['description'], 0, 100)) ?>...</p>
                                <span class="badge bg-<?= $c['status']=='Pending' ? 'warning' : ($c['status']=='Verified' ? 'success' : 'primary') ?>"><?= $c['status'] ?></span>
                                <p class="small text-muted"><?= $c['submitted_at'] ?></p>
                                <?php if ($c['proof']): ?>
                                    <a href="<?= $c['proof'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary">View Proof</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="mt-4">
            <a href="submit_complaint.php" class="btn btn-primary">Submit New Complaint</a>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>

