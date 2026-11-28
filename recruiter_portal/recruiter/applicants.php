<?php require_once '../includes/auth.php'; require_role('recruiter');
$pageTitle='Applicants'; $id=$_SESSION['user']['id']; $job=(int)($_GET['job'] ?? 0);
$own=$conn->prepare('SELECT title FROM jobs WHERE id=? AND recruiter_id=?'); $own->bind_param('ii',$job,$id); $own->execute();
$jt=$own->get_result()->fetch_assoc();
if (!$jt) { flash('Job not found.','danger'); header('Location: my_jobs.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST' && in_array($_POST['status'],['applied','shortlisted','rejected','hired'],true)) {
  $st=$conn->prepare('UPDATE applications SET status=? WHERE id=? AND job_id=?');
  $st->bind_param('sii',$_POST['status'],$_POST['app_id'],$job); $st->execute();
  flash('Application status updated.','success'); header('Location: applicants.php?job='.$job); exit;
}
require '../includes/header.php';
$rs=$conn->query("SELECT a.*, u.name, u.email, u.phone, p.qualification, p.skills, p.experience, p.resume
  FROM applications a JOIN users u ON u.id=a.seeker_id LEFT JOIN jobseeker_profiles p ON p.user_id=u.id
  WHERE a.job_id=$job ORDER BY a.applied_at DESC");
?>
<h4 class="mt-4">Applicants for: <?= e($jt['title']) ?></h4>
<table class="table table-bordered bg-white"><thead><tr><th>Candidate</th><th>Qualification / Experience</th><th>Skills</th><th>Resume</th><th>Status</th></tr></thead><tbody>
<?php while($a=$rs->fetch_assoc()): ?>
<tr><td><strong><?= e($a['name']) ?></strong><br><small><?= e($a['email']) ?><br><?= e($a['phone']) ?></small></td>
<td><?= e($a['qualification']) ?><br><small><?= e($a['experience']) ?></small></td><td><?= e($a['skills']) ?></td>
<td><?php if($a['resume']) echo '<a href="../uploads/'.e($a['resume']).'" target="_blank">Download</a>'; ?></td>
<td><form method="post" class="d-flex gap-1"><input type="hidden" name="app_id" value="<?= (int)$a['id'] ?>">
<select name="status" class="form-select form-select-sm">
<?php foreach(['applied','shortlisted','rejected','hired'] as $s) echo '<option value="'.$s.'" '.($a['status']===$s?'selected':'').'>'.ucfirst($s).'</option>'; ?>
</select><button class="btn btn-sm btn-primary">Update</button></form></td></tr>
<?php endwhile; ?></tbody></table>
<?php require '../includes/footer.php'; ?>
