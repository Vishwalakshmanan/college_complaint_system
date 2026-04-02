<?php
require 'config.php';

if (!isLoggedIn('admin')) {
    redirect('admin_login.php');
}

$stmt = $pdo->query("SELECT c.*, s.name, s.email FROM complaints c JOIN students s ON c.student_id = s.student_id ORDER BY c.submitted_at DESC");
$complaints = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-warning">
        <div class="container">
            <a class="navbar-brand" href="#">Admin Panel</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin_logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Complaints Dashboard</h2>
        <?php if (empty($complaints)): ?>
            <div class="alert alert-info">No complaints yet.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Proof</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($complaints as $c): ?>
                            <tr>
                                <td><?= $c['id'] ?></td>
                                <td><?= htmlspecialchars($c['name']) ?> (<?= $c['student_id'] ?>)</td>
                                <td><?= htmlspecialchars($c['title']) ?></td>
                                <td><span class="badge bg-<?= $c['status']=='Pending'?'warning':($c['status']=='Verified'?'success':'primary') ?>"><?= $c['status'] ?></span></td>
                                <td><?= date('Y-m-d H:i', strtotime($c['submitted_at'])) ?></td>
                                <td><?php if ($c['proof']): ?><a href="<?= $c['proof'] ?>" target="_blank">View</a><?php endif; ?></td>
                                <td>
                                    <?php if ($c['status'] == 'Pending'): ?>
                                        <form method="POST" action="manage_complaints.php" class="d-inline">
                                            <input type="hidden" name="complaint_id" value="<?= $c['id'] ?>">
                                            <button type="submit" name="verify" class="btn btn-sm btn-success">Verify</button>
                                            <button type="submit" name="delete" class="btn btn-sm btn-danger delete-btn">Delete</button>
                                        </form>
                                    <?php elseif ($c['status'] == 'Verified'): ?>
                                        <form method="POST" action="manage_complaints.php" class="d-inline">
                                            <input type="hidden" name="complaint_id" value="<?= $c['id'] ?>">
                                            <button type="submit" name="resolve" class="btn btn-sm btn-primary">Resolve</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>

