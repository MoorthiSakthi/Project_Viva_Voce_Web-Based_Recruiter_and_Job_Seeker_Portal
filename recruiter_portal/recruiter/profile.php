<?php require_once '../includes/auth.php'; require_role('recruiter');
$pageTitle='Company Profile'; $id=$_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $st=$conn->prepare('UPDATE recruiter_profiles SET company_name=?,website=?,location=?,about=? WHERE user_id=?');
  $st->bind_param('ssssi',$_POST['company_name'],$_POST['website'],$_POST['location'],$_POST['about'],$id);
  $st->execute(); flash('Company profile saved.','success'); header('Location: profile.php'); exit;
}
require '../includes/header.php';
$p=$conn->query("SELECT * FROM recruiter_profiles WHERE user_id=$id")->fetch_assoc();
?>
<div class="card mt-4"><div class="card-body"><h4>Company Profile</h4>
<form method="post">
 <div class="mb-3"><label class="form-label">Company name</label><input name="company_name" class="form-control" required value="<?= e($p['company_name']) ?>"></div>
 <div class="mb-3"><label class="form-label">Website</label><input name="website" class="form-control" value="<?= e($p['website']) ?>"></div>
 <div class="mb-3"><label class="form-label">Location</label><input name="location" class="form-control" value="<?= e($p['location']) ?>"></div>
 <div class="mb-3"><label class="form-label">About the company</label><textarea name="about" rows="4" class="form-control"><?= e($p['about']) ?></textarea></div>
 <button class="btn btn-primary">Save</button>
</form></div></div>
<?php require '../includes/footer.php'; ?>
