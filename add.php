<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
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
        <h3 class="text-center mb-4">Add New User</h3>
        <form method="POST">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="text-end">
                <a href="index.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" name="save" class="btn btn-custom">Save</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
<?php
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $sql = "INSERT INTO users (name, email, phone) VALUES ('$name', '$email', '$phone')";
    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger text-center mt-3'>Error: " . $conn->error . "</div>";
    }
}
?>
