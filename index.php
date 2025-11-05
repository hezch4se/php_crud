<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>User Directory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .header { background-color: #dc3545; color: white; padding: 20px; text-align: center; border-radius: 8px; }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-custom { background-color: #dc3545; color: white; border: none; }
        .btn-custom:hover { background-color: #a71d2a; }
        .table thead { background-color: #dc3545; color: white; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="header mb-4">
        <h2>User Management Portal</h2>
    </div>
    <div class="d-flex justify-content-end mb-3">
        <a href="add.php" class="btn btn-custom">Add New User</a>
    </div>
    <div class="card p-4">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $result = $conn->query("SELECT * FROM users ORDER BY id DESC");
            if ($result->num_rows > 0):
                while($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['name']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['phone']); ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5" class="text-center text-muted">No users found</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
