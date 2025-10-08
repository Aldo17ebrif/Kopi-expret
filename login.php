 <?php
include '../includes/config.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    // simple auth - default admin/admin123
    if ($user === 'admin' && $pass === 'admin123') {
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_user'] = 'admin';
        header('Location: dashboard.php');
        exit;
    } else {
        $msg = 'Login gagal. Periksa username & password.';
    }
}
?>
<?php include '../includes/header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h3>Admin Login</h3>
    <?php if($msg): ?><div class="alert alert-danger"><?=htmlspecialchars($msg)?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3">
        <label>Username</label>
        <input class="form-control" name="username" value="">
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input class="form-control" name="password" type="password" value="admin123">
      </div>
      <button class="btn btn-primary">Login</button>
    </form>
  </div>
</div>
<?php include '../includes/footer.php'; ?>