<?php
require_once 'config.php';

// Deletion only happens on POST (a GET link must never change data).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = mysqli_prepare($link, 'DELETE FROM employees WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: error.php'); exit; }

include 'header.php';
?>
<h2 class="mb-3">Delete Record</h2>
<form method="post" style="max-width:560px">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <div class="alert alert-danger">Are you sure you want to delete this employee record?</div>
    <button type="submit" class="btn btn-danger">Yes, delete</button>
    <a href="index.php" class="btn btn-secondary">No</a>
</form>
<?php include 'footer.php'; ?>
