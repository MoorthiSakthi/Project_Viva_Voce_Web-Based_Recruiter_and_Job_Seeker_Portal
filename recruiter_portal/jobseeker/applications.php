<?php require_once '../includes/auth.php'; require_role('jobseeker');
$pageTitle='My Applications'; require '../includes/header.php'; $uid=$_SESSION['user']['id'];
$rs=$conn->query("SELECT a.*, j.title, j.location, r.company_name FROM applications a
  JOIN jobs j ON j.id=a.job_id LEFT JOIN recruiter_profiles r ON r.user_id=j.recruiter_id
  WHERE a.seeker_id=$uid ORDER BY a.applied_at DESC");
$cls=['applied'=>'secondary','shortlisted'=>'info','rejected'=>'danger','hired'=>'success'];
?>
<h4 class="mt-4">My Applications</h4>
<table class="table table-bordered bg-white"><thead><tr><th>Job</th><th>Company</th><th>Location</th><th>Applied on</th><th>Status</th></tr></thead><tbody>
<?php while($a=$rs->fetch_assoc()): ?>
<tr><td><a href="../job.php?id=<?= (int)$a['job_id'] ?>"><?= e($a['title']) ?></a></td><td><?= e($a['company_name']) ?></td><td><?= e($a['location']) ?></td>
<td><?= e(date('d M Y',strtotime($a['applied_at']))) ?></td><td><span class="badge bg-<?= $cls[$a['status']] ?>"><?= e(ucfirst($a['status'])) ?></span></td></tr>
<?php endwhile; ?></tbody></table>
<?php require '../includes/footer.php'; ?>
