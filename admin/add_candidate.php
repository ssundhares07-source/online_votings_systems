<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$message = "";

if(isset($_POST['add'])){

    $name = $_POST['name'];
    $party = $_POST['party'];

    $query = "INSERT INTO candidates(name,party) VALUES('$name','$party')";

    if(mysqli_query($conn, $query)){
        $message = "Candidate added successfully";
    } else {
        $message = "Failed to add candidate";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Candidate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="app-home">

    <div class="overlay"></div>

    <div class="app-card login-card-style">
        <p class="welcome-text text-center">ADMIN PANEL</p>

        <h1 class="app-title text-center">Add Candidate</h1>
        <p class="app-subtitle text-center">Enter candidate details to include them in the election</p>

        <?php if($message != "") { ?>
            <div class="alert alert-info text-center">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST" class="mt-4">

            <div class="mb-3">
                <label class="form-label text-white">Candidate Name</label>
                <input type="text" name="name" class="form-control app-input" placeholder="Enter candidate name" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-white">Party Name</label>
                <input type="text" name="party" class="form-control app-input" placeholder="Enter party name" required>
            </div>

            <button type="submit" name="add" class="btn app-btn btn-register w-100 mt-3">Add Candidate</button>

            <div class="text-center mt-3">
                <a href="dashboard.php" class="bottom-link">Back to Dashboard</a>
            </div>

        </form>
    </div>

</body>
</html>