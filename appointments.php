<?php
require_once 'config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_appointment'])) {
        $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, notes) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('iissss', $_POST['patient_id'], $_POST['doctor_id'], $_POST['appointment_date'], $_POST['appointment_time'], $_POST['status'], $_POST['notes']);
        $message = $stmt->execute() ? 'Appointment booked successfully.' : 'Could not book appointment.';
    }
}
$patients = $conn->query("SELECT patient_id, patient_name FROM patients ORDER BY patient_name");
$doctors = $conn->query("SELECT doctor_id, doctor_name FROM doctors ORDER BY doctor_name");
$appointments = $conn->query("SELECT * FROM appointment_details ORDER BY appointment_date DESC, appointment_time DESC");
include 'partials/header.php';
?>
<div class="topbar"><div><p class="eyebrow">Scheduling</p><h1>Appointments</h1></div><div class="search"><input data-table-search="appointmentsTable" type="text" placeholder="Search appointments..."></div></div>
<?php if($message): ?><div class="alert success"><?php echo $message; ?></div><?php endif; ?>
<section class="panel"><div class="panel-head"><h2>Book Appointment</h2></div>
<form method="POST" class="form-grid">
<select name="patient_id" required><option value="">Select patient</option><?php while($p=$patients->fetch_assoc()): ?><option value="<?php echo $p['patient_id']; ?>"><?php echo htmlspecialchars($p['patient_name']); ?></option><?php endwhile; ?></select>
<select name="doctor_id" required><option value="">Select doctor</option><?php while($d=$doctors->fetch_assoc()): ?><option value="<?php echo $d['doctor_id']; ?>"><?php echo htmlspecialchars($d['doctor_name']); ?></option><?php endwhile; ?></select>
<input class="form-control" type="date" name="appointment_date" required>
<input class="form-control" type="time" name="appointment_time" required>
<select name="status"><option>Scheduled</option><option>Pending</option><option>Completed</option><option>Cancelled</option></select>
<input class="form-control" name="notes" placeholder="Short note">
<button class="btn" name="add_appointment">Book Appointment</button>
</form></section>
<section class="panel"><div class="panel-head"><h2>Appointment List</h2></div><div class="table-wrap"><table id="appointmentsTable"><thead><tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Department</th><th>Date</th><th>Time</th><th>Status</th><th>Notes</th></tr></thead><tbody>
<?php while($a=$appointments->fetch_assoc()): ?>
<tr><td>#<?php echo $a['appointment_id']; ?></td><td><?php echo htmlspecialchars($a['patient_name']); ?></td><td><?php echo htmlspecialchars($a['doctor_name']); ?></td><td><?php echo htmlspecialchars($a['department_name']); ?></td><td><?php echo $a['appointment_date']; ?></td><td><?php echo date('h:i A', strtotime($a['appointment_time'])); ?></td><td><span class="badge <?php echo $a['status']; ?>"><?php echo $a['status']; ?></span></td><td><?php echo htmlspecialchars($a['notes']); ?></td></tr>
<?php endwhile; ?>
</tbody></table></div></section>
<script src="assets/js/search.js"></script>
<?php include 'partials/footer.php'; ?>
