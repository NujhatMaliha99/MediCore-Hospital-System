<?php
require_once 'config/db.php';
include 'partials/header.php';

$counts = [];
$queries = [
    'patients' => 'SELECT COUNT(*) AS total FROM patients',
    'doctors' => 'SELECT COUNT(*) AS total FROM doctors',
    'appointments' => "SELECT COUNT(*) AS total FROM appointments WHERE appointment_date = CURDATE()",
    'pending_bills' => "SELECT COUNT(*) AS total FROM bills WHERE payment_status != 'Paid'"
];
foreach ($queries as $key => $sql) {
    $counts[$key] = $conn->query($sql)->fetch_assoc()['total'];
}
$due = $conn->query("SELECT COALESCE(SUM(total_amount - paid_amount),0) AS due FROM bills WHERE payment_status != 'Paid'")->fetch_assoc()['due'];
$recentPatients = $conn->query("SELECT * FROM patients ORDER BY patient_id DESC LIMIT 5");
$appointments = $conn->query("SELECT * FROM appointment_details WHERE appointment_date >= CURDATE() ORDER BY appointment_date, appointment_time LIMIT 5");
?>
<div class="topbar">
    <div>
        <p class="eyebrow">Good day, Admin</p>
        <h1>Hospital Dashboard</h1>
    </div>
    <div class="search">
        <input type="text" placeholder="Search patient, doctor, bill...">
        <div class="admin-pill">Admin</div>
    </div>
</div>

<section class="cards">
    <div class="card"><p>Total Patients</p><h3><?php echo $counts['patients']; ?></h3><span class="trend">Live from database</span></div>
    <div class="card"><p>Doctors</p><h3><?php echo $counts['doctors']; ?></h3><span class="trend">Across departments</span></div>
    <div class="card"><p>Today's Appointments</p><h3><?php echo $counts['appointments']; ?></h3><span class="trend">Scheduled today</span></div>
    <div class="card"><p>Pending Due</p><h3>৳<?php echo number_format($due); ?></h3><span class="trend">Unpaid/partial bills</span></div>
</section>

<section class="grid-2">
    <div class="panel">
        <div class="panel-head"><h2>Weekly Appointment Overview</h2><span class="muted">Demo chart</span></div>
        <div class="chart">
            <div class="bar" style="height:90px"></div><div class="bar" style="height:140px"></div><div class="bar" style="height:110px"></div><div class="bar" style="height:190px"></div><div class="bar" style="height:155px"></div><div class="bar" style="height:120px"></div><div class="bar" style="height:170px"></div>
        </div>
    </div>
    <div class="panel">
        <div class="panel-head"><h2>Upcoming Appointments</h2><a href="appointments.php" class="btn secondary small">View all</a></div>
        <?php while($row = $appointments->fetch_assoc()): ?>
            <div class="list-item">
                <div><h4><?php echo htmlspecialchars($row['patient_name']); ?></h4><p><?php echo htmlspecialchars($row['doctor_name']); ?> · <?php echo date('h:i A', strtotime($row['appointment_time'])); ?></p></div>
                <span class="badge <?php echo $row['status']; ?>"><?php echo $row['status']; ?></span>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<section class="panel">
    <div class="panel-head"><h2>Recent Patients</h2><a class="btn" href="patients.php">Manage Patients</a></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Gender</th><th>Age</th><th>Blood</th><th>Phone</th><th>Address</th></tr></thead>
            <tbody>
            <?php while($p = $recentPatients->fetch_assoc()): ?>
                <tr><td><?php echo htmlspecialchars($p['patient_name']); ?></td><td><?php echo $p['gender']; ?></td><td><?php echo $p['age']; ?></td><td><?php echo $p['blood_group']; ?></td><td><?php echo $p['phone']; ?></td><td><?php echo htmlspecialchars($p['address']); ?></td></tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include 'partials/footer.php'; ?>
