<?php require_once '../includes/auth.php'; require_role('jobseeker');
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: ../index.php'); exit; }
$job=(int)$_POST['job_id']; $uid=$_SESSION['user']['id']; $cl=trim($_POST['cover_letter'] ?? '');
$p=$conn->query("SELECT resume FROM jobseeker_profiles WHERE user_id=$uid")->fetch_assoc();
if (empty($p['resume'])) { flash('Please upload your resume in your profile before applying.','warning'); header('Location: profile.php'); exit; }
$chk=$conn->prepare("SELECT id FROM jobs WHERE id=? AND status='approved'"); $chk->bind_param('i',$job); $chk->execute();
if (!$chk->get_result()->num_rows) { flash('This job is no longer available.','danger'); header('Location: ../index.php'); exit; }
try {
  $st=$conn->prepare('INSERT INTO applications(job_id,seeker_id,cover_letter) VALUES(?,?,?)');
  $st->bind_param('iis',$job,$uid,$cl); $st->execute();
  flash('Application submitted successfully.','success');
} catch (mysqli_sql_exception $ex) { flash('You have already applied for this job.','warning'); }
header('Location: applications.php');
