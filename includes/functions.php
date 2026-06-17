<?php
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function flash(?string $message = null, string $type = 'success'): ?array
{
    if ($message !== null) {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        return null;
    }

    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function role_dashboard(string $role): string
{
    return match ($role) {
        'admin' => '/admin/dashboard.php',
        'innovator' => '/innovator/dashboard.php',
        'startup' => '/startup/dashboard.php',
        'investor' => '/investor/dashboard.php',
        'mentor' => '/mentor/dashboard.php',
        default => '/dashboard.php',
    };
}

function count_rows(PDO $pdo, string $table): int
{
    return (int) $pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
}

function recent(PDO $pdo, string $table, int $limit = 6): array
{
    $stmt = $pdo->prepare("SELECT * FROM {$table} ORDER BY created_at DESC LIMIT :limit");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
?>
