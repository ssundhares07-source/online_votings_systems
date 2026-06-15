<?php
include("db.php");

$message = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $aadhar = $_POST['aadhar'];

    // ✅ 1. Validate Aadhar length
    if(strlen($aadhar) != 12){
        $message = "Aadhar must be 12 digits";
    }

    // ✅ 2. Check duplicate Aadhar
    else{
        $check = mysqli_query($conn, "SELECT * FROM voters WHERE aadhar='$aadhar'");

        if(mysqli_num_rows($check) > 0){
            $message = "Aadhar already registered";
        }

        // ✅ 3. Insert only if valid
        else{
            $query = "INSERT INTO voters(name,email,password,aadhar)
                      VALUES('$name','$email','$password','$aadhar')";

            if(mysqli_query($conn, $query)){
                $message = "Registration Successful";
            } else {
                $message = "Registration Failed";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Voter Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="app-home">

    <div class="overlay"></div>

    <div class="app-card login-card-style">
        <p class="welcome-text text-center">SPARK ONLINE VOTING</p>

        <h1 class="app-title text-center">Voter Registration</h1>
        <p class="app-subtitle text-center">Register to participate in voting</p>

        <?php if($message != "") { ?>
            <div class="alert alert-info text-center">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST" class="mt-4" >

            <div class="mb-3">
                 <!-- <p>Full Name</p> -->
                <input type="text" name="name" class="form-label text-black" placeholder="Enter your Full name" required>
            </div>

            <div class="mb-3">
                <!-- <label class="form-label text-white">Email</label> -->
                <input type="email" name="email" class="form-label text-black" placeholder="Enter your E-mail" required>
            </div>
            <div class="mb-3">
    
    <input type="text" name="aadhar" class="form-control app-input"
           placeholder="Enter 12-digit Aadhar number" required maxlength="12">
</div>

            <div class="mb-3">
                <!-- <label class="form-label text-white">Password</label> -->
                <input type="password" name="password" class="form-label text-black" placeholder="Create a Password" required>
            </div>

            <button type="submit" name="register" class="btn app-btn btn-register w-100 mt-3">Register</button>

            <div class="text-center mt-3">
                <a href="login.php" class="bottom-link">Already registered? Login here</a>
            </div><br>

           <div>  <a href="logout.php" class="btn vote-logout-btn mt-2 mt-md-0">Back</a></div>


        </form>
    </div>

</body>
</html>