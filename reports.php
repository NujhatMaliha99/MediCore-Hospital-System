<?php
require_once 'config/db.php';
$dept = $conn->query("SELECT dep.department_name, COUNT(d.doctor_id) AS doctors FROM departments dep LEFT JOIN doctors d ON dep.department_id=d.department_id GROUP BY dep.department_id ORDER BY doctors DESC");
$stock = $conn->query("SELECT * FROM medicines WHERE stock_quantity <= reorder_level ORDER BY stock_quantity ASC");
$revenue = $conn->query("SELECT payment_status, COUNT(*) AS bills, SUM(total_amount) AS total FROM bills GROUP BY payment_status");
include 'partials/header.php';
?>
<div class="topbar"><div><p class="eyebrow">SQL Outputs</p><h1>Reports</h1></div></div>
<section class="grid-2">
<div class="panel"><div class="panel-head"><h2>Doctors by Department</h2></div><div class="table-wrap"><table><thead><tr><th>Department</th><th>Total Doctors</th></tr></thead><tbody><?php while($r=$dept->fetch_assoc()): ?><tr><td><?php echo $r['department_name']; ?></td><td><?php echo $r['doctors']; ?></td></tr><?php endwhile; ?></tbody></table></div></div>
<div class="panel"><div class="panel-head"><h2>Low Medicine Stock</h2></div><div class="table-wrap"><table><thead><tr><th>Medicine</th><th>Stock</th><th>Level</th></tr></thead><tbody><?php while($s=$stock->fetch_assoc()): ?><tr><td><?php echo $s['medicine_name']; ?></td><td><?php echo $s['stock_quantity']; ?></td><td><?php echo $s['reorder_level']; ?></td></tr><?php endwhile; ?></tbody></table></div></div>
</section>
<section class="panel"><div class="panel-head"><h2>Revenue Summary</h2></div><div class="table-wrap"><table><thead><tr><th>Status</th><th>Bills</th><th>Total Amount</th></tr></thead><tbody><?php while($x=$revenue->fetch_assoc()): ?><tr><td><span class="badge <?php echo $x['payment_status']; ?>"><?php echo $x['payment_status']; ?></span></td><td><?php echo $x['bills']; ?></td><td>৳<?php echo number_format($x['total'],2); ?></td></tr><?php endwhile; ?></tbody></table></div></section>
<?php include 'partials/footer.php'; ?>
