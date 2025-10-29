<?php
include __DIR__ . '/../../db_connect.php';

// 1️⃣ Count Barangays from baby_tbl (group by address or barangay column)
$barangayQuery = $pdo->query("
  SELECT address AS barangay_name, COUNT(*) AS total
  FROM baby_tbl
  GROUP BY address
");
$barangayNames = [];
$barangayCounts = [];
while ($row = $barangayQuery->fetch(PDO::FETCH_ASSOC)) {
  $barangayNames[] = $row['barangay_name'];
  $barangayCounts[] = $row['total'];
}

// 2️⃣ Get Completed and Pending Vaccines
$statusQuery = $pdo->query("
  SELECT 
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending
  FROM vaccination_sched_admin_tbl
");
$status = $statusQuery->fetch(PDO::FETCH_ASSOC);
$completedVaccines = $status['completed'] ?? 0;
$pendingVaccines = $status['pending'] ?? 0;

$ageQuery = $pdo->query("
  SELECT 
    SUM(CASE WHEN TIMESTAMPDIFF(MONTH, birth_date, CURDATE()) BETWEEN 0 AND 6 THEN 1 ELSE 0 END) AS group1,
    SUM(CASE WHEN TIMESTAMPDIFF(MONTH, birth_date, CURDATE()) BETWEEN 7 AND 12 THEN 1 ELSE 0 END) AS group2,
    SUM(CASE WHEN TIMESTAMPDIFF(MONTH, birth_date, CURDATE()) BETWEEN 13 AND 24 THEN 1 ELSE 0 END) AS group3,
    SUM(CASE WHEN TIMESTAMPDIFF(MONTH, birth_date, CURDATE()) BETWEEN 25 AND 60 THEN 1 ELSE 0 END) AS group4
  FROM baby_tbl
");
$age = $ageQuery->fetch(PDO::FETCH_ASSOC);
$ageGroup1 = $age['group1'] ?? 0;
$ageGroup2 = $age['group2'] ?? 0;
$ageGroup3 = $age['group3'] ?? 0;
$ageGroup4 = $age['group4'] ?? 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reports | LigtasBata</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="assets/css/style.css">

  <style>
    body {
      background-color: #f4faff;
      font-family: "Poppins", sans-serif;
    }

    h2 {
      font-weight: 600;
      color: #0d47a1;
    }

    /* Center button section */
    .chart-buttons {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 20px;
    }

    .chart-button {
      cursor: pointer;
      background-color: #e3f2fd;
      border-radius: 14px;
      width: 230px;
      height: 80px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-weight: 600;
      color: #0d47a1;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .chart-button:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 14px rgba(0,0,0,0.15);
      background-color: #bbdefb;
    }

    /* Responsive chart container */
    .chart-container {
      display: none;
      background-color: #ffffff;
      border-radius: 12px;
      padding: 20px;
      margin: 50px auto;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      width: 90%;
      max-width: 1500px; /* smaller, centered */
    }

    canvas {
      width: 100% !important;
      height: auto !important;
      max-height: 500px; /* make smaller */
    }

    @media (max-width: 600px) {
      .chart-button {
        width: 180px;
        height: 70px;
        font-size: 14px;
      }
    }
  </style>
</head>

<body>
<div class="container mt-5 text-center">
  <h2>Reports</h2>
  <p>Select a chart to view:</p>

  <!-- Centered Chart Buttons -->
  <div class="chart-buttons">
    <div class="chart-button" onclick="showChart('barangayChart')">Recorded Barangays</div>
    <div class="chart-button" onclick="showChart('vaccineStatusChart')">Completed vs Pending</div>
    <div class="chart-button" onclick="showChart('ageGroupChart')">Vaccination Coverage</div>
  </div>

  <!-- Charts -->
  <div class="chart-container" id="barangayChartContainer">
    <canvas id="barangayChart"></canvas>
  </div>

  <div class="chart-container" id="vaccineStatusChartContainer">
    <canvas id="vaccineStatusChart"></canvas>
  </div>

  <div class="chart-container" id="ageGroupChartContainer">
    <canvas id="ageGroupChart"></canvas>
  </div>

            <a href="../../dashboard_users.php" class="btn btn-secondary w-50 ms-2">Back</a>
  
</div>

<script>
// ======== SHOW CHART FUNCTION ========
function showChart(chartId) {
  document.querySelectorAll('.chart-container').forEach(el => el.style.display = 'none');
  document.getElementById(chartId + 'Container').style.display = 'block';
}

// ======== INITIAL DISPLAY ========
document.getElementById('barangayChartContainer').style.display = 'block';

// ======== 1ST GRAPH: RECORDED BARANGAYS ========
const barangayChart = new Chart(document.getElementById('barangayChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($barangayNames ?? ['Brgy. 1', 'Brgy. 2', 'Brgy. 3']) ?>,
    datasets: [{
      label: 'Recorded Barangays',
      data: <?= json_encode($barangayCounts ?? [5, 7, 3]) ?>,
      backgroundColor: 'rgba(54, 162, 235, 0.7)',
      borderColor: 'rgba(54, 162, 235, 1)',
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    scales: { y: { beginAtZero: true } },
    plugins: {
      title: {
        display: true,
        text: 'Number of Recorded Barangays'
      },
      legend: { display: false }
    }
  }
});

// ======== 2ND GRAPH: COMPLETED VS PENDING ========
const vaccineStatusChart = new Chart(document.getElementById('vaccineStatusChart'), {
  type: 'pie',
  data: {
    labels: ['Completed', 'Pending'],
    datasets: [{
      data: [<?= $completedVaccines ?? 20 ?>, <?= $pendingVaccines ?? 10 ?>],
      backgroundColor: [
        'rgba(75, 192, 192, 0.7)',
        'rgba(255, 206, 86, 0.7)'
      ],
      borderColor: [
        'rgba(75, 192, 192, 1)',
        'rgba(255, 206, 86, 1)'
      ],
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      title: {
        display: true,
        text: 'Vaccination Status (Completed vs Pending)'
      }
    }
  }
});

// ======== 3RD GRAPH: VACCINATION COVERAGE (BY AGE GROUP) ========
const ageGroupChart = new Chart(document.getElementById('ageGroupChart'), {
  type: 'line',
  data: {
    labels: ['0–6 months', '7–12 months', '1–2 years', '3–5 years'],
    datasets: [{
      label: 'Vaccinated Children',
      data: [<?= $ageGroup1 ?? 12 ?>, <?= $ageGroup2 ?? 18 ?>, <?= $ageGroup3 ?? 9 ?>, <?= $ageGroup4 ?? 5 ?>],
      borderColor: 'rgba(153, 102, 255, 1)',
      backgroundColor: 'rgba(153, 102, 255, 0.3)',
      fill: true,
      tension: 0.3
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    scales: { y: { beginAtZero: true } },
    plugins: {
      title: {
        display: true,
        text: 'Vaccination Coverage by Age Group'
      }
    }
  }
});
</script>
</body>
</html>
