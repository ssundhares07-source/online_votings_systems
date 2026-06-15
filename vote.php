<?php
session_start();
include("db.php");

if(!isset($_SESSION['voter_id'])){
    header("Location: login.php");
    exit();
}

$voter_id = $_SESSION['voter_id'];

$voter = mysqli_query($conn, "SELECT * FROM voters WHERE id='$voter_id'");
$voter_data = mysqli_fetch_assoc($voter);

$message = "";

if($voter_data['has_voted'] == 1){
    $message = "You have already cast your vote.";
}

if(isset($_POST['vote']) && $voter_data['has_voted'] == 0){

    $candidate = $_POST['candidate'];

    mysqli_query($conn, "INSERT INTO votes(voter_id,candidate_id) VALUES('$voter_id','$candidate')");
    mysqli_query($conn, "UPDATE voters SET has_voted=1 WHERE id='$voter_id'");

    $message = "Your vote has been submitted successfully.";

    $voter = mysqli_query($conn, "SELECT * FROM voters WHERE id='$voter_id'");
    $voter_data = mysqli_fetch_assoc($voter);
}

$candidates = mysqli_query($conn, "SELECT * FROM candidates");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vote Now</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="app-home">

    <div class="overlay"></div>

    <div class="vote-page-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <center><div>
               <center> <p class="welcome-text mb-1">Spark Online Voting</p>
                <h1 class="vote-title mb-0">Cast Your Vote</h1></center>
            </div></center>

            <a href="logout.php" class="btn vote-logout-btn mt-2 mt-md-0">Logout</a>
        </div>

        <p class="vote-subtitle">Choose your preferred candidate and submit your vote securely.</p>

        <?php if($message != "") { ?>
            <div class="alert <?php echo ($voter_data['has_voted'] == 1 && $message != 'Your vote has been submitted successfully.') ? 'alert-warning' : 'alert-success'; ?> text-center">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST">
            <div class="candidate-grid">
                <?php while($row = mysqli_fetch_assoc($candidates)){ ?>
                    <div class="candidate-card">
                        <label class="candidate-label">
                            <input type="radio" name="candidate" value="<?php echo $row['id']; ?>" class="candidate-radio" required <?php echo ($voter_data['has_voted'] == 1) ? 'disabled' : ''; ?>>

                            <div class="candidate-card-app">
                                <div class="candidate-avatar">
                                    <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                </div>

                                <h3 class="candidate-name"><?php echo $row['name']; ?></h3>
                                <p class="candidate-party"><?php echo $row['party']; ?></p>
                                <span class="vote-select-text">Tap to Select</span>
                            </div>
                        </label>
                    </div>
                <?php } ?>
            </div>

            <button type="submit" name="vote" class="btn vote-submit-btn w-100 mt-4" <?php echo ($voter_data['has_voted'] == 1) ? 'disabled' : ''; ?>>
                Submit Vote
            </button>
        </form>
    </div>

</body>
</html>