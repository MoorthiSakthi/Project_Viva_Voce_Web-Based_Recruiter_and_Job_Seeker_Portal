<?php
require_once __DIR__ . '/../config/db.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function require_role($role) {
    if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== $role) {
        header('Location: ' . BASE_URL . ($role === 'admin' ? '/admin/login.php' : '/login.php'));
        exit;
    }
}

function flash($msg = null, $type = 'info') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return; }
    if (!empty($_SESSION['flash'])) {
        [$m, $t] = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return '<div class="alert alert-' . e($t) . ' mt-3">' . e($m) . '</div>';
    }
    return '';
}

function login_user($conn, $email, $password, $roles) {
    $st = $conn->prepare('SELECT id,name,email,password,role,status FROM users WHERE email=?');
    $st->bind_param('s', $email);
    $st->execute();
    $u = $st->get_result()->fetch_assoc();
    if (!$u || !password_verify($password, $u['password'])) return 'Invalid email or password.';
    if (!in_array($u['role'], $roles, true)) return 'This account cannot sign in here.';
    if ($u['status'] === 'blocked') return 'Your account has been blocked by the administrator.';
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'role' => $u['role']];
    return null;
}
