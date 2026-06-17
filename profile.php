<?php
$pageTitle = 'Profile';
include __DIR__ . '/includes/header.php';
require_login();
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name) {
        $stmt = $pdo->prepare('UPDATE users SET name = ? WHERE id = ?');
        $stmt->execute([$name, $user['id']]);
        $_SESSION['user']['name'] = $name;
        flash('Profile updated.');
        redirect('/profile.php');
    }
}
?>
<form class="form" method="post">
    <h1><?= t('profile') ?></h1>
    <p class="muted"><?= e($user['email']) ?> · <?= e($user['role']) ?></p>
    <label><?= t('name') ?></label>
    <input name="name" value="<?= e($user['name']) ?>" required>
    <div class="actions"><button type="submit">Save</button></div>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
