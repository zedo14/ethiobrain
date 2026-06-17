<?php
$pageTitle = 'Add Startup'; include __DIR__ . '/../includes/header.php'; require_role(['startup']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO startups (user_id, name, sector, stage, funding_needed, pitch) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([current_user()['id'], trim($_POST['name']), trim($_POST['sector']), trim($_POST['stage']), (float)$_POST['funding_needed'], trim($_POST['pitch'])]);
    flash('Startup added.'); redirect('/startup/dashboard.php');
}
?>
<form class="form" method="post"><h1>Add Startup</h1><label>Name</label><input name="name" required><label>Sector</label><input name="sector" required><label>Stage</label><input name="stage" required><label>Funding Needed</label><input type="number" name="funding_needed" min="0" step="0.01"><label>Pitch</label><textarea name="pitch" required></textarea><div class="actions"><button>Save</button></div></form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
