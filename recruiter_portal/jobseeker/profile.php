<?php require_once '../includes/auth.php'; require_role('jobseeker');
$pageTitle='My Profile'; $id=$_SESSION['user']['id']; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $resume = null;
  if (!empty($_FILES['resume']['name'])) {
    $ext = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext,['pdf','doc','docx'],true)) $err='Resume must be PDF, DOC or DOCX.';
    elseif ($_FILES['resume']['size'] > 2*1024*1024) $err='Resume must be under 2 MB.';
    else {
      $resume = 'resume_'.$id.'_'.time().'.'.$ext;
      move_uploaded_file($_FILES['resume']['tmp_name'], __DIR__.'/../uploads/'.$resume);
    }
  }
  if (!$err) {
    $q=$_POST['qualification']; $s=$_POST['skills']; $x=$_POST['experience']; $l=$_POST['location'];
    if ($resume) {
      $st=$conn->prepare('UPDATE jobseeker_profiles SET qualification=?,skills=?,experience=?,location=?,resume=? WHERE user_id=?');
      $st->bind_param('sssssi',$q,$s,$x,$l,$resume,$id);
    } else {
      $st=$conn->prepare('UPDATE jobseeker_profiles SET qualification=?,skills=?,experience=?,location=? WHERE user_id=?');
      $st->bind_param('ssssi',$q,$s,$x,$l,$id);
    }
    $st->execute(); flash('Profile updated.','success'); header('Location: profile.php'); exit;
  }
}
require '../includes/header.php';
$p=$conn->query("SELECT * FROM jobseeker_profiles WHERE user_id=$id")->fetch_assoc();
?>
<div class="card mt-4"><div class="card-body"><h4>My Profile</h4>
<?php if($err) echo '<div class="alert alert-danger">'.e($err).'</div>'; ?>
<form method="post" enctype="multipart/form-data">
 <div class="row">
  <div class="col-md-6 mb-3"><label class="form-label">Qualification</label><input name="qualification" class="form-control" value="<?= e($p['qualification']) ?>"></div>
  <div class="col-md-6 mb-3"><label class="form-label">Experience</label><input name="experience" class="form-control" placeholder="e.g. 2 years" value="<?= e($p['experience']) ?>"></div>
  <div class="col-md-6 mb-3"><label class="form-label">Skills (comma separated)</label><input name="skills" class="form-control" value="<?= e($p['skills']) ?>"></div>
  <div class="col-md-6 mb-3"><label class="form-label">Preferred location</label><input name="location" class="form-control" value="<?= e($p['location']) ?>"></div>
 </div>
 <div class="mb-3"><label class="form-label">Resume (PDF/DOC/DOCX, max 2 MB)</label><input type="file" name="resume" class="form-control">
  <?php if($p['resume']) echo '<small class="text-success">Current: '.e($p['resume']).'</small>'; ?></div>
 <button class="btn btn-primary">Save</button>
</form></div></div>
<?php require '../includes/footer.php'; ?>
