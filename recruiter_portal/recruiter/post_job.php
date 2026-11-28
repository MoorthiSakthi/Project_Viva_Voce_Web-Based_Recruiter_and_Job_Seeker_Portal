<?php require_once '../includes/auth.php'; require_role('recruiter');
$pageTitle='Post a Job'; $id=$_SESSION['user']['id']; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $t=trim($_POST['title']); $d=trim($_POST['description']);
  if ($t===''||$d==='') $err='Title and description are required.';
  else {
    $dl = $_POST['deadline'] ?: null;
    $st=$conn->prepare('INSERT INTO jobs(recruiter_id,title,category,description,skills,location,job_type,salary,deadline) VALUES(?,?,?,?,?,?,?,?,?)');
    $st->bind_param('issssssss',$id,$t,$_POST['category'],$d,$_POST['skills'],$_POST['location'],$_POST['job_type'],$_POST['salary'],$dl);
    $st->execute(); flash('Job submitted. It will be visible after admin approval.','success'); header('Location: my_jobs.php'); exit;
  }
}
require '../includes/header.php'; ?>
<div class="card mt-4"><div class="card-body"><h4>Post a Job</h4>
<?php if($err) echo '<div class="alert alert-danger">'.e($err).'</div>'; ?>
<form method="post"><div class="row">
 <div class="col-md-6 mb-3"><label class="form-label">Job title</label><input name="title" class="form-control" required></div>
 <div class="col-md-6 mb-3"><label class="form-label">Category</label><input name="category" class="form-control" placeholder="IT, Finance, Sales..."></div>
 <div class="col-md-6 mb-3"><label class="form-label">Location</label><input name="location" class="form-control"></div>
 <div class="col-md-3 mb-3"><label class="form-label">Type</label><select name="job_type" class="form-select"><option>Full-time</option><option>Part-time</option><option>Internship</option><option>Contract</option></select></div>
 <div class="col-md-3 mb-3"><label class="form-label">Salary</label><input name="salary" class="form-control" placeholder="e.g. 4-6 LPA"></div>
 <div class="col-md-8 mb-3"><label class="form-label">Required skills</label><input name="skills" class="form-control"></div>
 <div class="col-md-4 mb-3"><label class="form-label">Last date to apply</label><input type="date" name="deadline" class="form-control"></div>
 <div class="col-12 mb-3"><label class="form-label">Description</label><textarea name="description" rows="6" class="form-control" required></textarea></div>
</div><button class="btn btn-primary">Submit for Approval</button></form></div></div>
<?php require '../includes/footer.php'; ?>
