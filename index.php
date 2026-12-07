<?php
require_once 'config.php';
include 'header.php';

$result = mysqli_query($link, 'SELECT id, name, address, salary FROM employees ORDER BY id DESC');
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Employee Details</h2>
    <a href="create.php" class="btn btn-success">+ Add New Employee</a>
</div>

<?php if (mysqli_num_rows($result) > 0): ?>
<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
        <tr><th>#</th><th>Name</th><th>Address</th><th>Salary</th><th style="width:200px">Actions</th></tr>
    </thead>
    <tbody>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= h($row['id']) ?></td>
            <td><?= h($row['name']) ?></td>
            <td><?= h($row['address']) ?></td>
            <td>$<?= number_format((float) $row['salary'], 2) ?></td>
            <td>
                <a href="read.php?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-info">View</a>
                <a href="update.php?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete.php?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
    <div class="alert alert-info">No records were found.</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
