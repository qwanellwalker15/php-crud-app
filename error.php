<?php
http_response_code(404);
include 'header.php';
?>
<h2 class="mb-3">Invalid Request</h2>
<div class="alert alert-danger">Sorry, that record could not be found or the request was invalid.</div>
<a href="index.php" class="btn btn-primary">Back to list</a>
<?php include 'footer.php'; ?>
