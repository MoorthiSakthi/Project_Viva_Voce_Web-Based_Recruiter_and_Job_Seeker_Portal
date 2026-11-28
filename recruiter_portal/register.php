<?php $pageTitle='Register'; require 'includes/header.php';
$err = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name=trim($_POST['name']); $email=trim($_POST['email']); $phone=trim($_POST['phone']);
  $pass=$_POST['password']; $role=$_POST['role'];
  if (!in_array($role,['jobseeker','recruiter'],true)) $err='Invalid role.';
  elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)) $err='Enter a valid email address.';
  elseif (strlen($pass)<6) $err='Password must be at least 6 characters.';
  elseif (!preg_match('/^[0-9]{10}$/',$phone)) $err='Phone number must be 10 digits.';
  else {
    $c=$conn->prepare('SELECT id FROM users WHERE email=?'); $c->bind_param('s',$email); $c->execute();
    if ($c->get_result()->num_rows) $err='Email already registered.';
    else {
      $hash=password_hash($pass,PASSWORD_DEFAULT);
      $i=$conn->prepare('INSERT INTO users(name,email,password,phone,role) VALUES(?,?,?,?,?)');
      $i->bind_param('sssss',$name,$email,$hash,$phone,$role); $i->execute();
      $uid=$conn->insert_id;
      if ($role==='jobseeker') { $p=$conn->prepare('INSERT INTO jobseeker_profiles(user_id) VALUES(?)'); }
      else { $p=$conn->prepare('INSERT INTO recruiter_profiles(user_id) VALUES(?)'); }
      $p->bind_param('i',$uid); $p->execute();
      flash('Registration successful. Please login.','success'); header('Location: login.php'); exit;
    }
  }
}
?>
<div class="row justify-content-center mt-4"><div class="col-md-6"><div class="card"><div class="card-body">
<h4>Create an account</h4>
<?php if($err) echo '<div class="alert alert-danger">'.e($err).'</div>'; ?>
<form method="post">
  <div class="mb-3"><label class="form-label">Full name</label><input name="name" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Mobile (10 digits)</label><input name="phone" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">I am a</label>
    <select name="role" class="form-select"><option value="jobseeker">Job Seeker</option><option value="recruiter">Recruiter</option></select></div>
  <button class="btn btn-primary w-100">Register</button>
</form></div></div></div></div>
<?php require 'includes/footer.php'; ?>
