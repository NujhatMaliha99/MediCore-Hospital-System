<?php
require_once 'config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_patient'])) {
        $stmt = $conn->prepare("INSERT INTO patients (patient_name, gender, age, blood_group, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssisss', $_POST['patient_name'], $_POST['gender'], $_POST['age'], $_POST['blood_group'], $_POST['phone'], $_POST['address']);
        $message = $stmt->execute() ? 'Patient added successfully.' : 'Could not add patient.';
    }
    if (isset($_POST['delete_patient'])) {
        $stmt = $conn->prepare("DELETE FROM patients WHERE patient_id = ?");
        $stmt->bind_param('i', $_POST['patient_id']);
        $message = $stmt->execute() ? 'Patient deleted successfully.' : 'Could not delete patient.';
    }
}
$patients = $conn->query("SELECT * FROM patients ORDER BY patient_id DESC");
include 'partials/header.php';
?>
<div class="topbar"><div><p class="eyebrow">Patient Records</p><h1>Patients</h1></div><div class="search"><input data-table-search="patientsTable" type="text" placeholder="Search patients..."></div></div>
<?php if($message): ?><div class="alert success"><?php echo $message; ?></div><?php endif; ?>
<section class="panel">
    <div class="panel-head"><h2>Add New Patient</h2></div>
    <form method="POST" class="form-grid">
        <input class="form-control" name="patient_name" placeholder="Patient name" required>
        <select name="gender" required><option value="">Select gender</option><option>Male</option><option>Female</option><option>Other</option></select>
        <input class="form-control" name="age" type="number" placeholder="Age" required>
        <input class="form-control" name="blood_group" placeholder="Blood group">
        <input class="form-control" name="phone" placeholder="Phone">
        <input class="form-control" name="address" placeholder="Address">
        <button class="btn" name="add_patient" type="submit">Add Patient</button>
    </form>
</section>
<section class="panel">
    <div class="panel-head"><h2>Patient List</h2><span class="muted">CRUD connected to MySQL</span></div>
    <div class="table-wrap"><table id="patientsTable"><thead><tr><th>ID</th><th>Name</th><th>Gender</th><th>Age</th><th>Blood</th><th>Phone</th><th>Address</th><th>Action</th></tr></thead><tbody>
    <?php while($p = $patients->fetch_assoc()): ?>
        <tr><td>#<?php echo $p['patient_id']; ?></td><td><?php echo htmlspecialchars($p['patient_name']); ?></td><td><?php echo $p['gender']; ?></td><td><?php echo $p['age']; ?></td><td><?php echo $p['blood_group']; ?></td><td><?php echo $p['phone']; ?></td><td><?php echo htmlspecialchars($p['address']); ?></td><td><form method="POST" onsubmit="return confirm('Delete this patient?')"><input type="hidden" name="patient_id" value="<?php echo $p['patient_id']; ?>"><button class="btn danger small" name="delete_patient">Delete</button></form></td></tr>
    <?php endwhile; ?>
    </tbody></table></div>
</section>
<script src="assets/js/search.js"></script>
<?php include 'partials/footer.php'; ?>
