<?php
// Redirect to view_job.php (new filename)
$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($job_id) {
    header("Location: view_job.php?id=$job_id");
} else {
    header('Location: home.php');
}
exit;
