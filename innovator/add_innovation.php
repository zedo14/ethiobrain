<?php
$pageTitle = 'Add Innovation'; include __DIR__ . '/../includes/header.php'; require_role(['innovator']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO innovations (user_id, title, category, description) VALUES (?, ?, ?, ?)');
    $stmt->execute([current_user()['id'], trim($_POST['title']), trim($_POST['category']), trim($_POST['description'])]);
    flash('Innovation submitted.'); redirect('/innovator/my_projects.php');
}
?>
<form class="form" method="post"><h1>Add Innovation</h1><label>Title</label><input name="title" required><label>Category</label><input name="category" required><label>Description</label><textarea name="description" required></textarea><div class="actions"><button>Save</button></div></form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
