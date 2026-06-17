<?php
$pageTitle = 'Upload Research'; include __DIR__ . '/../includes/header.php'; require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO research_papers (user_id, title, category, abstract) VALUES (?, ?, ?, ?)');
    $stmt->execute([current_user()['id'], trim($_POST['title']), trim($_POST['category']), trim($_POST['abstract'])]);
    flash('Research uploaded.'); redirect('/research/repository.php');
}
?>
<form class="form" method="post"><h1>Upload Research</h1><label>Title</label><input name="title" required><label>Category</label><input name="category" required><label>Abstract</label><textarea name="abstract" required></textarea><div class="actions"><button>Upload</button></div></form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
