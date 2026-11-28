<?php require_once '../includes/auth.php'; require_role('recruiter');
$pageTitle='My Jobs'; $id=$_SESSION['user']['id'];
if (isset($_GET['close'])) {
  $st=$conn->prepare("UPDATE jobs SET status='closed' WHERE id=? AND recruiter_id=?");
  $st->bind_param('ii',$_GET['close'],$id); $st->execute(); flash('Job closed.','info'); header('Location: my_jobs.php'); exit;
}
require '../includes/header.php';
$rs=$conn->query("SELECT j.*, (SELECT COUNT(*) FROM applications a WHERE a.job_id=j.id) apps FROM jobs j WHERE recruiter_id=$id ORDER BY created_at DESC");
$cls=['pending'=>'warning','approved'=>'success','rejected'=>'danger','closed'=>'secondary'];
?>
<h4 class="mt-4">My Jobs</h4>
<table class="table table-bordered bg-white"><thead><tr><th>Title</th><th>Location</th><th>Status</th><th>Applicants</th><th>Actions</th></tr></thead><tbody>
<?php while($j=$rs->fetch_assoc()): ?>
<tr><td><?= e($j['title']) ?></td><td><?= e($j['location']) ?></td>
<td><span class="badge bg-<?= $cls[$j['status']] ?>"><?= e(ucfirst($j['status'])) ?></span></td><td><?= (int)$j['apps'] ?></td>
<td><a class="btn btn-sm btn-primary" href="applicants.php?job=<?= (int)$j['id'] ?>">Applicants</a>
<?php if($j['status']==='approved'): ?> <a class="btn btn-sm btn-outline-danger" href="?close=<?= (int)$j['id'] ?>" onclick="return confirm('Close this job?')">Close</a><?php endif; ?></td></tr>
<?php endwhile; ?></tbody></table>
<?php require '../includes/footer.php'; ?>
