<?php
$pageTitle = 'Register';
include __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'innovator';

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($pass) >= 6 && in_array($role, $roles, true)) {
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
        try {
            $stmt->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $role]);
            flash('Account created. You can log in now.');
            redirect('/login.php');
        } catch (PDOException $e) {
            flash('Email already exists.', 'error');
        }
    } else {
        flash('Please enter valid details. Password must be at least 6 characters.', 'error');
    }
}
?>
<form class="form" method="post" data-validate>
    <h1><?= t('register') ?></h1>
    <label><?= t('name') ?></label>
    <input name="name" required>
    <label><?= t('email') ?></label>
    <input type="email" name="email" required>
    <label><?= t('password') ?></label>
    <input type="password" name="password" minlength="6" required>
    <label><?= t('role') ?></label>
    <select name="role">
        <?php foreach (array_slice($roles, 1) as $role): ?>
            <option value="<?= e($role) ?>"><?= ucfirst($role) ?></option>
        <?php endforeach; ?>
    </select>
    <div class="actions"><button type="submit"><?= t('submit') ?></button></div>
</form>
<script src="<?= BASE_URL ?>/assets/js/validation.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
