<?php require_once '../includes/auth.php'; require_role('admin'); $pageTitle='Manage Users';
if (isset($_GET['id'], $_GET['do'])) {
  $id=(int)$_GET['id'];
  if ($_GET['do']==='block')   $conn->query("UPDATE users SET status='blocked' WHERE id=$id AND role<>'admin'");
  if ($_GET['do']==='unblock') $conn->query("UPDATE users SET status='active' WHERE id=$id");
  if ($_GET['do']==='delete')  $conn->query("DELETE FROM users WHERE id=$id AND role<>'admin'");
  flash('User updated.','success'); header('Location: users.php'); exit;
}
require '../includes/header.php';
$rs=$conn->query("SELECT * FROM users WHERE role<>'admin' ORDER BY created_at DESC");
?>
<h4 class="mt-4">Registered Users</h4>
<table class="table table-bordered bg-white"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php while($x=$rs->fetch_assoc()): ?>
<tr><td><?= e($x['name']) ?></td><td><?= e($x['email']) ?></td><td><?= e($x['phone']) ?></td><td><?= e(ucfirst($x['role'])) ?></td>
<td><span class="badge bg-<?= $x['status']==='active'?'success':'danger' ?>"><?= e($x['status']) ?></span></td>
<td><?php if($x['status']==='active'): ?><a class="btn btn-sm btn-warning" href="?do=block&id=<?= (int)$x['id'] ?>">Block</a>
<?php else: ?><a class="btn btn-sm btn-success" href="?do=unblock&id=<?= (int)$x['id'] ?>">Unblock</a><?php endif; ?>
<a class="btn btn-sm btn-outline-danger" href="?do=delete&id=<?= (int)$x['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a></td></tr>
<?php endwhile; ?></tbody></table>
<?php require '../includes/footer.php'; ?>
