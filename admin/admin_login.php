<?php
session_start();
include __DIR__ . '/../db.php';

$message = "";

if(isset($_POST['login'])){

    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $_SESSION['admin'] = $user;
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid admin username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="app-home">

    <div class="overlay"></div>

    <div class="app-card login-card-style">
        <p class="welcome-text text-center">ADMIN ACCESS</p>
        <h4 class="app-title text-center">SPARK ONLINE VOTING</h4>
        <h1 class="app-title text-center">Admin Login</h1>
        <p class="app-subtitle text-center">Sign in to manage the voting system</p>

        <?php if($message != "") { ?>
            <div class="alert alert-danger text-center">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST" class="mt-4">

            <div class="mb-3">
                <label class="form-label text-white">Username</label>
                <input type="text" name="username" class="form-control app-input" placeholder="Enter admin username" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-white">Password</label>
                <input type="password" name="password" class="form-control app-input" placeholder="Enter admin password" required>
            </div>

            <button type="submit" name="login" class="btn app-btn btn-admin w-100 mt-3">Login</button>

            <div class="text-center mt-3">
                <a href="../index.php" class="bottom-link">Back to Home</a>
            </div>

        </form>
    </div>

</body>
</html>