<?php
session_start();
include_once '../include/auth_check.php';


?>

<?php
include '../include/head.php';

$conn = new mysqli("localhost", "root", "", "passco_db");

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

/* ================= SAFE COUNT FUNCTION ================= */
function countData($conn, $sql, $types = "", $params = []) {
    $stmt = $conn->prepare($sql);

    if ($types && $params) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();

    $stmt->close();

    return (int)($row['t'] ?? 0);
}

/* ================= DATA ================= */
$totalUsers = countData($conn, "SELECT COUNT(*) AS t FROM user_signup");
$totalFiles = countData($conn, "SELECT COUNT(*) AS t FROM past_questions");

$male = countData($conn, "SELECT COUNT(*) AS t FROM user_signup WHERE gender=?", "s", ["Male"]);
$female = countData($conn, "SELECT COUNT(*) AS t FROM user_signup WHERE gender=?", "s", ["Female"]);

/* MONTHLY DATA */
$monthlyUsers = [];
$monthlyFiles = [];

for ($m = 1; $m <= 12; $m++) {

    $monthlyUsers[] = countData(
        $conn,
        "SELECT COUNT(*) AS t FROM user_signup WHERE MONTH(created_at)=?",
        "i",
        [$m]
    );

    $monthlyFiles[] = countData(
        $conn,
        "SELECT COUNT(*) AS t FROM past_questions WHERE MONTH(created_at)=?",
        "i",
        [$m]
    );
}
?>

<div class="app-layout">

<?php include '../include/side.php'; ?>

<main class="dashboard">

    <!-- ================= STATS (TOP) ================= -->
    <section class="stats-hero">

        <div class="stat-card">
            <div class="icon users"><i class="fas fa-users"></i></div>
            <div class="info">
                <h2><?= $totalUsers ?></h2>
                <p>Total Users</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="icon male"><i class="fas fa-male"></i></div>
            <div class="info">
                <h2><?= $male ?></h2>
                <p>Male Users</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="icon female"><i class="fas fa-female"></i></div>
            <div class="info">
                <h2><?= $female ?></h2>
                <p>Female Users</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="icon files"><i class="fas fa-folder"></i></div>
            <div class="info">
                <h2><?= $totalFiles ?></h2>
                <p>Total Files</p>
            </div>
        </div>

    </section>

    <!-- ================= CHARTS (BOTTOM) ================= -->
    <section class="charts">

        <div class="chart-box">
            <h4>User Growth</h4>
            <canvas id="userChart"></canvas>
        </div>

        <div class="chart-box">
            <h4>Gender Ratio</h4>
            <canvas id="genderChart"></canvas>
        </div>

        <div class="chart-box full">
            <h4>File Upload Trends</h4>
            <canvas id="fileChart"></canvas>
        </div>

    </section>

</main>
</div>

<!-- ================= CSS ================= -->
<style>
:root {
    --bg: #0b1220;
    --card: rgba(17, 24, 39, 0.65);
    --border: rgba(255,255,255,0.08);
    --text: #e5e7eb;
    --muted: rgba(255,255,255,0.6);
    --radius: 14px;
}

body {
    margin: 0;
    font-family: Inter, sans-serif;
    background: var(--bg);
    color: var(--text);
}

/* ================= LAYOUT ================= */
.app-layout {
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR FIXED */
.sidebar {
    width: 250px;
    position: fixed;
    height: 100vh;
    left: 0;
    top: 0;
    z-index: 1000;
}

/* DASHBOARD */
.dashboard {
    margin-left: 250px;
    width: calc(100% - 250px);
    padding: 16px;
}

/* ================= STATS ================= */
.stats-hero {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-bottom: 18px;
}

.stat-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 12px;
    display: flex;
    gap: 10px;
    align-items: center;
    transition: 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
}

.icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
}

.icon.users { background: #38bdf8; }
.icon.male { background: #3b82f6; }
.icon.female { background: #ec4899; }
.icon.files { background: #fbbf24; }

.info h2 {
    margin: 0;
    font-size: 18px;
}

.info p {
    margin: 2px 0 0;
    font-size: 11px;
    color: var(--muted);
}

/* ================= CHARTS ================= */
.charts {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}

.chart-box {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 14px;
    height: 240px;
}

.chart-box.full {
    grid-column: span 2;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 900px) {

    .stats-hero {
        grid-template-columns: repeat(2, 1fr);
    }

    .charts {
        grid-template-columns: 1fr;
    }

    .chart-box.full {
        grid-column: span 1;
    }

    .dashboard {
        margin-left: 0;
        width: 100%;
    }

    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }
}
</style>

<!-- ================= CHART JS ================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

/* USER GROWTH */
new Chart(document.getElementById("userChart"), {
    type: "line",
    data: {
        labels: months,
        datasets: [{
            data: <?= json_encode($monthlyUsers) ?>,
            borderColor: "#38bdf8",
            backgroundColor: "rgba(56,189,248,0.15)",
            fill: true,
            tension: 0.4,
            pointRadius: 2
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        maintainAspectRatio: false
    }
});

/* GENDER */
new Chart(document.getElementById("genderChart"), {
    type: "doughnut",
    data: {
        labels: ["Male", "Female"],
        datasets: [{
            data: [<?= $male ?>, <?= $female ?>],
            backgroundColor: ["#3b82f6", "#ec4899"]
        }]
    },
    options: {
        cutout: "70%",
        plugins: { legend: { position: "bottom" } }
    }
});

/* FILE TREND */
new Chart(document.getElementById("fileChart"), {
    type: "bar",
    data: {
        labels: months,
        datasets: [{
            data: <?= json_encode($monthlyFiles) ?>,
            backgroundColor: "#fbbf24",
            borderRadius: 6
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

</body>
</html>