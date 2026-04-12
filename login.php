<?php
session_start();
include 'db_connect.php';

$message = "";
$toastClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if the email exists
    $stmt = $conn->prepare("SELECT id, username, password FROM userdata WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hashedPassword);
        $stmt->fetch();

        if ($password === $hashedPassword) {
            $_SESSION['user_id'] = $id;
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;

            header("Location:activities.php");
            exit();
        } else {
            $message = "Incorrect password!";
            $toastClass = "bg-danger";
        }
    } else {
        $message = "Email not found!";
        $toastClass = "bg-warning";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    
<div class="container p-5">
    <?php if ($message): ?>
        <div class="alert <?php echo $toastClass; ?> text-white">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form action="" method="post" class="form-control p-4" style="max-width: 400px; margin: auto;">
        <h4 class="mb-4">Login</h4>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Login</button>

        <p class="mt-3 text-center">
            Don't have an account? <a href="registration.php">Register</a>
        </p>
    </form>
</div>
</body>
</html>
