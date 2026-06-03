<?php
require_once 'config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_bill'])) {
        $status = $_POST['paid_amount'] >= $_POST['total_amount'] ? 'Paid' : ($_POST['paid_amount'] > 0 ? 'Partial' : 'Unpaid');
        $stmt = $conn->prepare("INSERT INTO bills (patient_id, total_amount, paid_amount, payment_status, bill_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('iddss', $_POST['patient_id'], $_POST['total_amount'], $_POST['paid_amount'], $status, $_POST['bill_date']);
        $message = $stmt->execute() ? 'Bill created successfully.' : 'Could not create bill.';
    }
}
$patients = $conn->query("SELECT patient_id, patient_name FROM patients ORDER BY patient_name");
$bills = $conn->query("SELECT b.*, p.patient_name, (b.total_amount-b.paid_amount) AS due_amount FROM bills b JOIN patients p ON b.patient_id=p.patient_id ORDER BY b.bill_id DESC");
include 'partials/header.php';
?>
<div class="topbar"><div><p class="eyebrow">Finance</p><h1>Billing</h1></div><div class="search"><input data-table-search="billingTable" type="text" placeholder="Search bills..."></div></div>
<?php if($message): ?><div class="alert success"><?php echo $message; ?></div><?php endif; ?>
<section class="panel"><div class="panel-head"><h2>Create Bill</h2></div>
<form method="POST" class="form-grid">
<select name="patient_id" required><option value="">Select patient</option><?php while($p=$patients->fetch_assoc()): ?><option value="<?php echo $p['patient_id']; ?>"><?php echo htmlspecialchars($p['patient_name']); ?></option><?php endwhile; ?></select>
<input class="form-control" type="number" step="0.01" name="total_amount" placeholder="Total amount" required>
<input class="form-control" type="number" step="0.01" name="paid_amount" placeholder="Paid amount" value="0" required>
<input class="form-control" type="date" name="bill_date" required>
<button class="btn" name="add_bill">Generate Bill</button>
</form></section>
<section class="panel"><div class="panel-head"><h2>Bill Records</h2></div><div class="table-wrap"><table id="billingTable"><thead><tr><th>Bill</th><th>Patient</th><th>Total</th><th>Paid</th><th>Due</th><th>Date</th><th>Status</th></tr></thead><tbody>
<?php while($b=$bills->fetch_assoc()): ?>
<tr><td>#<?php echo $b['bill_id']; ?></td><td><?php echo htmlspecialchars($b['patient_name']); ?></td><td>৳<?php echo number_format($b['total_amount'],2); ?></td><td>৳<?php echo number_format($b['paid_amount'],2); ?></td><td>৳<?php echo number_format($b['due_amount'],2); ?></td><td><?php echo $b['bill_date']; ?></td><td><span class="badge <?php echo $b['payment_status']; ?>"><?php echo $b['payment_status']; ?></span></td></tr>
<?php endwhile; ?>
</tbody></table></div></section>
<script src="assets/js/search.js"></script>
<?php include 'partials/footer.php'; ?>
