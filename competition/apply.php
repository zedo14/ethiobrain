<?php
$pageTitle = 'Apply'; include __DIR__ . '/../includes/header.php'; require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO competition_applications (competition_id, user_id, proposal) VALUES (?, ?, ?)');
    $stmt->execute([(int)$_POST['competition_id'], current_user()['id'], trim($_POST['proposal'])]);
    flash('Application sent.'); redirect('/competition/contests.php');
}
$competitions = $pdo->query('SELECT * FROM competitions ORDER BY deadline ASC')->fetchAll();
?>
<form class="form" method="post"><h1>Apply</h1><label>Competition</label><select name="competition_id"><?php foreach ($competitions as $item): ?><option value="<?= (int)$item['id'] ?>"><?= e($item['title']) ?></option><?php endforeach; ?></select><label>Proposal</label><textarea name="proposal" required></textarea><div class="actions"><button>Apply</button></div></form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
