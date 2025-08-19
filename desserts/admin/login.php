<?php
session_start();
include '../includes/db.php'; // DB connection

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Check if connection is valid
    if ($conn) {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows === 1) {
                $admin = $res->fetch_assoc();
                if (password_verify($password, $admin['password'])) {
                    $_SESSION['admin'] = $admin['username'];
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $error = "Invalid password.";
                }
            } else {
                $error = "Admin user not found.";
            }

            $stmt->close();
        } else {
            $error = "Prepare failed: " . $conn->error;
        }
    } else {
        $error = "Database connection failed.";
    }
}
?>

<!-- HTML Login Form -->
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="text-center">Admin Login</h3>
    <form method="POST" class="card p-4 col-md-6 mx-auto shadow">
        <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <button class="btn btn-primary w-100">Login</button>
		 <div>
		 <br>
		 <a href="../index.php" class="btn btn-secondary">⬅️ Back to Home</a>
		 </div>
    </form>
</div>
</body>
</html>
