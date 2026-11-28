<?php require_once '../includes/auth.php'; require_role('admin'); $pageTitle='Moderate Jobs';
if (isset($_GET['id'], $_GET['do'])) {
  $map=['approve'=>'approved','reject'=>'rejected','close'=>'closed'];
  if (isset($map[$_GET['do']])) {
    $st=$conn->prepare('UPDATE jobs SET status=? WHERE id=?'); $st->bind_param('si',$map[$_GET['do']],$_GET['id']); $st->execute();
    flash('Job status updated.','success');
  } elseif ($_GET['do']==='delete') {
    $st=$conn->prepare('DELETE FROM jobs WHERE id=?'); $st->bind_param('i',$_GET['id']); $st->execute(); flash('Job deleted.','info');
  }
  header('Location: jobs.php'); exit;
}
require '../includes/header.php';
$rs=$conn->query("SELECT j.*, r.company_name, u.name FROM jobs j JOIN users u ON u.id=j.recruiter_id LEFT JOIN recruiter_profiles r ON r.user_id=j.recruiter_id ORDER BY FIELD(j.status,'pending','approved','rejected','closed'), j.created_at DESC");
$cls=['pending'=>'warning','approved'=>'success','rejected'=>'danger','closed'=>'secondary'];
?>
<h4 class="mt-4">All Job Postings</h4>
<table class="table table-bordered bg-white"><thead><tr><th>Title</th><th>Recruiter / Company</th><th>Location</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php while($j=$rs->fetch_assoc()): ?>
<tr><td><?= e($j['title']) ?></td><td><?= e($j['name']) ?><br><small><?= e($j['company_name']) ?></small></td><td><?= e($j['location']) ?></td>
<td><span class="badge bg-<?= $cls[$j['status']] ?>"><?= e(ucfirst($j['status'])) ?></span></td>
<td><?php if($j['status']==='pending'): ?>
 <a class="btn btn-sm btn-success" href="?do=approve&id=<?= (int)$j['id'] ?>">Approve</a>
 <a class="btn btn-sm btn-warning" href="?do=reject&id=<?= (int)$j['id'] ?>">Reject</a><?php endif; ?>
 <a class="btn btn-sm btn-outline-danger" href="?do=delete&id=<?= (int)$j['id'] ?>" onclick="return confirm('Delete permanently?')">Delete</a></td></tr>
<?php endwhile; ?></tbody></table>
<?php require '../includes/footer.php'; ?>
