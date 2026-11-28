<?php require_once '../includes/auth.php'; require_role('jobseeker');
$pageTitle='Job Seeker Dashboard'; require '../includes/header.php';
$id=$_SESSION['user']['id'];
$r=$conn->query("SELECT COUNT(*) t, SUM(status='shortlisted') s, SUM(status='hired') h, SUM(status='rejected') r FROM applications WHERE seeker_id=$id")->fetch_assoc();
?>
<h3 class="mt-4">Welcome, <?= e($_SESSION['user']['name']) ?></h3>
<div class="row g-3 my-3">
  <div class="col-md-3"><div class="stat bg-primary"><h2><?= (int)$r['t'] ?></h2>Applications</div></div>
  <div class="col-md-3"><div class="stat bg-info"><h2><?= (int)$r['s'] ?></h2>Shortlisted</div></div>
  <div class="col-md-3"><div class="stat bg-success"><h2><?= (int)$r['h'] ?></h2>Hired</div></div>
  <div class="col-md-3"><div class="stat bg-danger"><h2><?= (int)$r['r'] ?></h2>Rejected</div></div>
</div>
<a class="btn btn-primary" href="../index.php">Browse Jobs</a>
<a class="btn btn-outline-primary" href="applications.php">My Applications</a>
<a class="btn btn-outline-secondary" href="profile.php">Edit Profile &amp; Resume</a>
<?php require '../includes/footer.php'; ?>
