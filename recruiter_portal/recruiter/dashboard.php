<?php require_once '../includes/auth.php'; require_role('recruiter');
$pageTitle='Recruiter Dashboard'; require '../includes/header.php'; $id=$_SESSION['user']['id'];
$j=$conn->query("SELECT COUNT(*) t, SUM(status='approved') a, SUM(status='pending') p FROM jobs WHERE recruiter_id=$id")->fetch_assoc();
$ap=$conn->query("SELECT COUNT(*) c FROM applications a JOIN jobs j ON j.id=a.job_id WHERE j.recruiter_id=$id")->fetch_assoc();
?>
<h3 class="mt-4">Welcome, <?= e($_SESSION['user']['name']) ?></h3>
<div class="row g-3 my-3">
  <div class="col-md-3"><div class="stat bg-primary"><h2><?= (int)$j['t'] ?></h2>Jobs posted</div></div>
  <div class="col-md-3"><div class="stat bg-success"><h2><?= (int)$j['a'] ?></h2>Approved</div></div>
  <div class="col-md-3"><div class="stat bg-warning"><h2><?= (int)$j['p'] ?></h2>Pending approval</div></div>
  <div class="col-md-3"><div class="stat bg-dark"><h2><?= (int)$ap['c'] ?></h2>Applications</div></div>
</div>
<a class="btn btn-primary" href="post_job.php">Post a Job</a>
<a class="btn btn-outline-primary" href="my_jobs.php">My Jobs</a>
<a class="btn btn-outline-secondary" href="profile.php">Company Profile</a>
<?php require '../includes/footer.php'; ?>
