<?php $pageTitle='Job Details'; require 'includes/header.php';
$id = (int)($_GET['id'] ?? 0);
$st = $conn->prepare("SELECT j.*, r.company_name, r.website, r.about FROM jobs j LEFT JOIN recruiter_profiles r ON r.user_id=j.recruiter_id WHERE j.id=? AND j.status='approved'");
$st->bind_param('i',$id); $st->execute(); $j = $st->get_result()->fetch_assoc();
if (!$j) { echo '<p class="mt-4">Job not found.</p>'; require 'includes/footer.php'; exit; }
$applied = false;
if ($u && $u['role']==='jobseeker') {
  $c = $conn->prepare('SELECT id FROM applications WHERE job_id=? AND seeker_id=?');
  $c->bind_param('ii',$id,$u['id']); $c->execute(); $applied = (bool)$c->get_result()->fetch_assoc();
}
?>
<div class="card mt-4"><div class="card-body">
  <h3><?= e($j['title']) ?></h3>
  <p class="text-muted"><?= e($j['company_name']) ?> &middot; <?= e($j['location']) ?> &middot; <?= e($j['job_type']) ?> &middot; <?= e($j['salary']) ?></p>
  <p><strong>Skills:</strong> <?= e($j['skills']) ?></p>
  <p><strong>Apply before:</strong> <?= e($j['deadline'] ?: 'Open') ?></p>
  <hr><p><?= nl2br(e($j['description'])) ?></p>
  <?php if ($u && $u['role']==='jobseeker'): ?>
    <?php if ($applied): ?><div class="alert alert-success">You have already applied for this job.</div>
    <?php else: ?>
    <form method="post" action="jobseeker/apply.php">
      <input type="hidden" name="job_id" value="<?= $id ?>">
      <label class="form-label">Cover letter (optional)</label>
      <textarea name="cover_letter" class="form-control mb-3" rows="4"></textarea>
      <button class="btn btn-primary">Apply Now</button>
    </form><?php endif; ?>
  <?php elseif (!$u): ?><a class="btn btn-primary" href="login.php">Login to apply</a>
  <?php endif; ?>
</div></div>
<?php require 'includes/footer.php'; ?>
