<?php
$pageTitle = 'Login';
include __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([trim($_POST['email'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
        redirect(role_dashboard($user['role']));
    }
    flash('Invalid email or password.', 'error');
}
?>
<form class="form" method="post" data-validate>
    <h1><?= t('login') ?></h1>
    <label><?= t('email') ?></label>
    <input type="email" name="email" required>
    <label><?= t('password') ?></label>
    <input type="password" name="password" required>
    <div class="actions"><button type="submit"><?= t('login') ?></button></div>
</form>
<script src="<?= BASE_URL ?>/assets/js/validation.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
