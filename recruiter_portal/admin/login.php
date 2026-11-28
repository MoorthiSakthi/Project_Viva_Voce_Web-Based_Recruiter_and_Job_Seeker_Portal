<?php require_once '../includes/auth.php'; $pageTitle='Admin Login'; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $err = login_user($conn, trim($_POST['email']), $_POST['password'], ['admin']);
  if (!$err) { header('Location: dashboard.php'); exit; }
}
require '../includes/header.php'; ?>
<div class="row justify-content-center mt-5"><div class="col-md-5"><div class="card border-danger"><div class="card-body">
<h4 class="text-danger">Administrator Login</h4>
<?php if($err) echo '<div class="alert alert-danger">'.e($err).'</div>'; ?>
<form method="post">
 <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
 <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
 <button class="btn btn-danger w-100">Login</button>
</form></div></div></div></div>
<?php require '../includes/footer.php'; ?>
