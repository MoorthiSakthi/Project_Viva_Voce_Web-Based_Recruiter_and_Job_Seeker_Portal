<?php require_once '../includes/auth.php'; require_role('admin');
$pageTitle='Admin Dashboard'; require '../includes/header.php';
$c=$conn->query("SELECT
 (SELECT COUNT(*) FROM users WHERE role='jobseeker') seekers,
 (SELECT COUNT(*) FROM users WHERE role='recruiter') recruiters,
 (SELECT COUNT(*) FROM jobs) jobs,
 (SELECT COUNT(*) FROM jobs WHERE status='pending') pending,
 (SELECT COUNT(*) FROM applications) apps")->fetch_assoc();
?>
<h3 class="mt-4">Administrator Dashboard</h3>
<div class="row g-3 my-3">
 <div class="col-md-2"><div class="stat bg-primary"><h2><?= $c['seekers'] ?></h2>Job seekers</div></div>
 <div class="col-md-2"><div class="stat bg-info"><h2><?= $c['recruiters'] ?></h2>Recruiters</div></div>
 <div class="col-md-2"><div class="stat bg-success"><h2><?= $c['jobs'] ?></h2>Jobs</div></div>
 <div class="col-md-3"><div class="stat bg-warning"><h2><?= $c['pending'] ?></h2>Awaiting approval</div></div>
 <div class="col-md-3"><div class="stat bg-dark"><h2><?= $c['apps'] ?></h2>Applications</div></div>
</div>
<a class="btn btn-primary" href="jobs.php">Moderate Jobs</a>
<a class="btn btn-outline-primary" href="users.php">Manage Users</a>
<?php require '../includes/footer.php'; ?>
