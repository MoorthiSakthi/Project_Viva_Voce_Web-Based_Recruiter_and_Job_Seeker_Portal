<?php $pageTitle = 'Find Jobs'; require 'includes/header.php';
$q = trim($_GET['q'] ?? ''); $loc = trim($_GET['loc'] ?? ''); $type = $_GET['type'] ?? '';
$sql = "SELECT j.*, r.company_name FROM jobs j
        LEFT JOIN recruiter_profiles r ON r.user_id=j.recruiter_id
        WHERE j.status='approved' AND (j.deadline IS NULL OR j.deadline>=CURDATE())";
$types = ''; $params = [];
if ($q !== '')   { $sql .= " AND (j.title LIKE ? OR j.skills LIKE ? OR r.company_name LIKE ?)"; $l="%$q%"; array_push($params,$l,$l,$l); $types.='sss'; }
if ($loc !== '') { $sql .= " AND j.location LIKE ?"; $params[]="%$loc%"; $types.='s'; }
if ($type !== '') { $sql .= " AND j.job_type=?"; $params[]=$type; $types.='s'; }
$sql .= " ORDER BY j.created_at DESC";
$st = $conn->prepare($sql);
if ($params) $st->bind_param($types, ...$params);
$st->execute(); $jobs = $st->get_result();
?>
<div class="hero rounded-bottom mb-4 px-4">
  <h1 class="fw-bold">Find your next opportunity</h1>
  <p class="lead">Search verified openings from recruiters across India.</p>
  <form class="row g-2" method="get">
    <div class="col-md-5"><input class="form-control" name="q" placeholder="Job title, skill or company" value="<?= e($q) ?>"></div>
    <div class="col-md-3"><input class="form-control" name="loc" placeholder="Location" value="<?= e($loc) ?>"></div>
    <div class="col-md-2"><select class="form-select" name="type"><option value="">Any type</option>
      <?php foreach (['Full-time','Part-time','Internship','Contract'] as $t) echo '<option '.($type===$t?'selected':'').'>'.$t.'</option>'; ?></select></div>
    <div class="col-md-2"><button class="btn btn-warning w-100">Search</button></div>
  </form>
</div>
<?php if ($jobs->num_rows === 0): ?><p class="text-muted">No jobs match your search.</p><?php endif; ?>
<div class="row g-3">
<?php while ($j = $jobs->fetch_assoc()): ?>
  <div class="col-md-6"><div class="card job-card h-100"><div class="card-body">
    <h5><?= e($j['title']) ?></h5>
    <div class="text-muted mb-2"><?= e($j['company_name'] ?: 'Company') ?> &middot; <?= e($j['location']) ?></div>
    <span class="badge bg-primary"><?= e($j['job_type']) ?></span>
    <span class="badge bg-success"><?= e($j['salary'] ?: 'Not disclosed') ?></span>
    <p class="mt-2 small"><?= e(mb_strimwidth($j['description'],0,140,'...')) ?></p>
    <a href="job.php?id=<?= (int)$j['id'] ?>" class="btn btn-outline-primary btn-sm">View &amp; Apply</a>
  </div></div></div>
<?php endwhile; ?>
</div>
<?php require 'includes/footer.php'; ?>
