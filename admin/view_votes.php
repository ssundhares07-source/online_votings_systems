<?php
session_start();
include __DIR__ . '/../db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$query = "SELECT candidates.name, COUNT(votes.candidate_id) AS total
          FROM candidates
          LEFT JOIN votes ON votes.candidate_id = candidates.id
          GROUP BY candidates.id, candidates.name
          ORDER BY total DESC";

$result = mysqli_query($conn, $query);

$labels = [];
$data = [];
$winner = "";
$winnerVotes = 0;
$totalVotes = 0;

while($row = mysqli_fetch_assoc($result)){
    $labels[] = $row['name'];
    $data[] = $row['total'];

     $totalVotes += $row['total'];

    if($winner == ""){
        $winner = $row['name'];
        $winnerVotes = $row['total'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Election Results</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="results-full-page">

    <div class="results-overlay"></div>

    <div class="results-container-fluid">
        <div class="results-header d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <p class="welcome-text mb-1">ADMIN PANEL</p>
                 <h3 class="section-title">SPARK ONLINE VOTINGS</h3>
                <h1 class="results-main-title mb-0">Election Result</h1>
                
            </div>

            <a href="dashboard.php" class="btn vote-logout-btn mt-2 mt-md-0">Back to Dashboard</a>
        </div>
        

       <div class="winner-banner mb-4">
    <h3 class="mb-2">🏆 Winner</h3>
    <h2 class="mb-2"><?php echo $winner; ?></h2>

    <p>Total Votes for Winner: <?php echo $winnerVotes; ?></p>
    <p><strong>Total Votes Cast: <?php echo $totalVotes; ?></strong></p>
</div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="full-result-card h-100">
                    <h3 class="section-title">Vote Chart</h3>
                    <div class="chart-box">
                        <canvas id="voteChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="full-result-card h-100">
                    <h3 class="section-title">Vote Summary</h3>

                    <div class="table-responsive">
                        <table class="table custom-result-table align-middle text-center mb-0">
                            <thead>
                                <tr>
                                    <th>Candidate Name</th>
                                    <th>Total Votes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                for($i = 0; $i < count($labels); $i++){
                                    echo "<tr>";
                                    echo "<td>".$labels[$i]."</td>";
                                    echo "<td>".$data[$i]."</td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('voteChart').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'Votes',
                    data: <?php echo json_encode($data); ?>,
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: "#ffffff",
                            font: {
                                size: 14
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: "#ffffff",
                            font: {
                                size: 13
                            }
                        },
                        grid: {
                            color: "rgba(255,255,255,0.08)"
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: "#ffffff",
                            stepSize: 1
                        },
                        grid: {
                            color: "rgba(255,255,255,0.08)"
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>