<?php
require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: error.php'); exit; }

$stmt = mysqli_prepare($link, 'SELECT id, name, address, salary FROM employees WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$row) { header('Location: error.php'); exit; }

include 'header.php';
?>
<h2 class="mb-3">View Record</h2>
<dl class="row" style="max-width:560px">
    <dt class="col-sm-3">Name</dt><dd class="col-sm-9"><?= h($row['name']) ?></dd>
    <dt class="col-sm-3">Address</dt><dd class="col-sm-9"><?= h($row['address']) ?></dd>
    <dt class="col-sm-3">Salary</dt><dd class="col-sm-9">$<?= number_format((float) $row['salary'], 2) ?></dd>
</dl>
<a href="index.php" class="btn btn-primary">Back</a>
<?php include 'footer.php'; ?>
