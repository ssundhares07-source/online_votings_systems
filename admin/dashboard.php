<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="app-home">

    <div class="overlay"></div>

    <div class="admin-dashboard-card">
        <p class="welcome-text text-center">ADMIN PANEL</p>
        <h4 class="app-title text-center">SPARK ONLINE VOTING</h4>
        <h1 class="app-title text-center">Admin Dashboard</h1>
        <p class="app-subtitle text-center">Manage candidates, results, and voting activities</p>
<div class="row g-3 mt-3">
    <div class="col-md-6">
        <a href="add_candidate.php" class="admin-box text-decoration-none d-block">
            <h3>Add Candidate</h3>
            <p>Insert candidate details into the system</p>
        </a>
    </div>

    <div class="col-md-6">
        <a href="view_votes.php" class="admin-box text-decoration-none d-block">
            <h3>View Results</h3>
            <p>Check election results and vote count</p>
        </a>
    </div>

    <div class="col-md-6">
        <a href="voter_vote_details.php" class="admin-box text-decoration-none d-block">
            <h3>Voter Details</h3>
            <p>See which voter voted for which candidate</p>
        </a>
    </div>
</div>
               

        <div class="text-center mt-4">
            <a href="../logout.php" class="btn vote-logout-btn">Logout</a>
        </div>
    </div>

</body>
</html>