<?php $pageTitle='Login'; require 'includes/header.php';
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $err = login_user($conn, trim($_POST['email']), $_POST['password'], ['jobseeker','recruiter']);
  if (!$err) { header('Location: '.BASE_URL.'/'.$_SESSION['user']['role'].'/dashboard.php'); exit; }
}
?>
<div class="row justify-content-center mt-5"><div class="col-md-5"><div class="card"><div class="card-body">
<h4>Login</h4>
<?php if($err) echo '<div class="alert alert-danger">'.e($err).'</div>'; ?>
<form method="post">
  <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
  <button class="btn btn-primary w-100">Login</button>
</form>
<p class="mt-3 mb-0 small">New here? <a href="register.php">Create an account</a></p>
</div></div></div></div>
<?php require 'includes/footer.php'; ?>
