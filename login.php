<?php
session_start();
include("db.php");

$message = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM voters WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $data = mysqli_fetch_assoc($result);
        $_SESSION['voter_id'] = $data['id'];
        header("Location: vote.php");
        exit();
    } else {
        $message = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Voter Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="app-home">

    <div class="overlay"></div>

    <div class="app-card login-card-style">
        <p class="welcome-text text-center">WELCOME TO</p>
        <h4 class="welcome-text text-center">SPARK ONLINE VOTING</h4>

        <h1 class="app-title text-center">Voter Login</h1>
        <p class="app-subtitle text-center">Sign in to continue voting</p>

        <?php if($message != "") { ?>
            <div class="alert alert-danger text-center">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST" class="mt-4">

            <div class="mb-3">
                <label class="form-label text-white">Email</label>
                <input type="email" name="email" class="form-control app-input" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-white">Password</label>
                <input type="password" name="password" class="form-control app-input" placeholder="Enter your password" required>
            </div>

            <button type="submit" name="login" class="btn app-btn btn-login w-100 mt-3">Login</button>

            <div class="text-center mt-3">
                <a href="register.php" class="bottom-link">New voter? Register here</a>
            </div>

        </form>
    </div>

</body>
</html>