<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$search = "";

if(isset($_POST['search'])){
    $search = $_POST['search_name'];

    $query = "SELECT voters.name AS voter_name,
                     voters.email AS voter_email,
                     voters.aadhar AS voter_aadhar,
                     candidates.name AS candidate_name,
                     candidates.party AS candidate_party
              FROM votes
              INNER JOIN voters ON votes.voter_id = voters.id
              INNER JOIN candidates ON votes.candidate_id = candidates.id
              WHERE voters.name LIKE '%$search%'
              ORDER BY voters.name ASC";
}else{
    $query = "SELECT voters.name AS voter_name,
                     voters.email AS voter_email,
                     voters.aadhar AS voter_aadhar,
                     candidates.name AS candidate_name,
                     candidates.party AS candidate_party
              FROM votes
              INNER JOIN voters ON votes.voter_id = voters.id
              INNER JOIN candidates ON votes.candidate_id = candidates.id
              ORDER BY voters.name ASC";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Voter Vote Details</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="results-full-page">

    <div class="results-overlay"></div>

    <div class="results-container-fluid">
        <div class="results-header d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <p class="welcome-text mb-1">ADMIN PANEL</p>
                <h1 class="results-main-title mb-0">SPARK ONLINE VOTING</h1>
            </div>

            <a href="dashboard.php" class="btn vote-logout-btn mt-2 mt-md-0">Back to Dashboard</a>
        </div>

        <div class="full-result-card">
            <h3 class="section-title">Voter Vote Details</h3>
            
            <form method="POST" class="search_engine" id="search_engine">

<div class="row align-items-center g-3">

    <div class="row-md-6">
        <input type="text"
               name="search_name"
               class="form-control app-input"
               placeholder="Search voter by name..."
               value="<?php echo $search; ?>">
    </div>

    <div class="col-md-3">
        <button type="submit"
                name="search"
                class="btn btn-success search-btn w-100">
            Search
        </button>
        <a href="voter_vote_details.php"
           class="btn btn-danger clear-btn w-100">
            Clear
        </a>
    </div>
    

    <!-- <div class="col-md-3">
        <a href="voter_vote_details.php"
           class="btn btn-danger clear-btn w-100">
            Clear
        </a>
    </div> -->

</div>

</form>


            <div class="table-responsive">
                <table class="table custom-result-table align-middle text-center mb-0">
                    <thead>
                        <tr>
                            <th>Voter Name</th>
                            <th>Voter Email</th>
                            <th>Aadhar Number</th>
                            <th>Candidate Voted</th>
                            <th>Party</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_assoc($result)){
                                echo "<tr>";
                                echo "<td>" . $row['voter_name'] . "</td>";
                                echo "<td>" . $row['voter_email'] . "</td>";
                                echo "<td>" . $row['voter_aadhar'] . "</td>";
                                echo "<td>" . $row['candidate_name'] . "</td>";
                                echo "<td>" . $row['candidate_party'] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>No votes found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>