<?php
require_once 'config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_doctor'])) {
        $stmt = $conn->prepare("INSERT INTO doctors (doctor_name, specialization, phone, email, department_id, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssis', $_POST['doctor_name'], $_POST['specialization'], $_POST['phone'], $_POST['email'], $_POST['department_id'], $_POST['status']);
        $message = $stmt->execute() ? 'Doctor added successfully.' : 'Could not add doctor.';
    }
    if (isset($_POST['delete_doctor'])) {
        $stmt = $conn->prepare("DELETE FROM doctors WHERE doctor_id = ?");
        $stmt->bind_param('i', $_POST['doctor_id']);
        $message = $stmt->execute() ? 'Doctor deleted successfully.' : 'Could not delete doctor.';
    }
}
$departments = $conn->query("SELECT * FROM departments ORDER BY department_name");
$doctors = $conn->query("SELECT d.*, dep.department_name FROM doctors d LEFT JOIN departments dep ON d.department_id=dep.department_id ORDER BY d.doctor_id DESC");
include 'partials/header.php';
?>
<div class="topbar"><div><p class="eyebrow">Medical Staff</p><h1>Doctors</h1></div><div class="search"><input data-table-search="doctorsTable" type="text" placeholder="Search doctors..."></div></div>
<?php if($message): ?><div class="alert success"><?php echo $message; ?></div><?php endif; ?>
<section class="panel">
    <div class="panel-head"><h2>Add Doctor</h2></div>
    <form method="POST" class="form-grid">
        <input class="form-control" name="doctor_name" placeholder="Doctor name" required>
        <input class="form-control" name="specialization" placeholder="Specialization" required>
        <input class="form-control" name="phone" placeholder="Phone">
        <input class="form-control" name="email" placeholder="Email">
        <select name="department_id" required><option value="">Department</option><?php while($d=$departments->fetch_assoc()): ?><option value="<?php echo $d['department_id']; ?>"><?php echo $d['department_name']; ?></option><?php endwhile; ?></select>
        <select name="status"><option>Available</option><option>Busy</option><option>Off Duty</option></select>
        <button class="btn" name="add_doctor">Add Doctor</button>
    </form>
</section>
<section class="panel"><div class="panel-head"><h2>Doctor List</h2></div><div class="table-wrap"><table id="doctorsTable"><thead><tr><th>ID</th><th>Name</th><th>Specialization</th><th>Department</th><th>Phone</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php while($doc=$doctors->fetch_assoc()): ?>
<tr><td>#<?php echo $doc['doctor_id']; ?></td><td><?php echo htmlspecialchars($doc['doctor_name']); ?></td><td><?php echo htmlspecialchars($doc['specialization']); ?></td><td><?php echo htmlspecialchars($doc['department_name']); ?></td><td><?php echo $doc['phone']; ?></td><td><span class="badge <?php echo str_replace(' ', '', $doc['status']); ?>"><?php echo $doc['status']; ?></span></td><td><form method="POST" onsubmit="return confirm('Delete this doctor?')"><input type="hidden" name="doctor_id" value="<?php echo $doc['doctor_id']; ?>"><button class="btn danger small" name="delete_doctor">Delete</button></form></td></tr>
<?php endwhile; ?>
</tbody></table></div></section>
<script src="assets/js/search.js"></script>
<?php include 'partials/footer.php'; ?>
