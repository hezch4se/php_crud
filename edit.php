<?php include 'db.php'; ?>
<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM users WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f0f0; font-family: 'Segoe UI'; }
        .card { border: none; box-shadow: 0 3px 10px rgba(0,0,0,0.1); margin-top: 60px; }
        .btn-custom { background-color: #dc3545; color: white; border: none; }
        .btn-custom:hover { background-color: #a71d2a; }
    </style>
</head>
<body>
<div class="container col-md-6">
    <div class="card p-4">
        <h3 class="text-center mb-4">Edit User</h3>
        <form method="POST">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="<?= $row['name']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= $row['email']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= $row['phone']; ?>" required>
            </div>
            <div class="text-end">
                <a href="index.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" name="update" class="btn btn-custom">Update</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
<?php
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $sql = "UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger text-center mt-3'>Error updating record: " . $conn->error . "</div>";
    }
}
?>
