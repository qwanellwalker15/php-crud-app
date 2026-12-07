<?php
require_once 'config.php';

$name = $address = $salary = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $salary  = trim($_POST['salary'] ?? '');

    if ($name === '' || !preg_match('/^[\p{L}\s\'.-]+$/u', $name)) {
        $errors['name'] = 'Please enter a valid name.';
    }
    if ($address === '') {
        $errors['address'] = 'Please enter an address.';
    }
    if ($salary === '' || !is_numeric($salary) || $salary < 0) {
        $errors['salary'] = 'Please enter a positive number.';
    }

    if (!$errors) {
        $stmt = mysqli_prepare($link, 'INSERT INTO employees (name, address, salary) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssd', $name, $address, $salary);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header('Location: index.php');
        exit;
    }
}

include 'header.php';
?>
<h2 class="mb-3">Create Record</h2>
<p class="text-muted">Fill in the form to add an employee to the database.</p>
<form method="post" novalidate style="max-width:560px">
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= h($name) ?>">
        <div class="invalid-feedback"><?= h($errors['name'] ?? '') ?></div>
    </div>
    <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"><?= h($address) ?></textarea>
        <div class="invalid-feedback"><?= h($errors['address'] ?? '') ?></div>
    </div>
    <div class="mb-3">
        <label class="form-label">Salary</label>
        <input type="text" name="salary" class="form-control <?= isset($errors['salary']) ? 'is-invalid' : '' ?>" value="<?= h($salary) ?>">
        <div class="invalid-feedback"><?= h($errors['salary'] ?? '') ?></div>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>
<?php include 'footer.php'; ?>
