<?php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /index.php');
    exit;
}
$page_title = 'Editar Usuário';
include __DIR__ . '/../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';
$success = '';

// Fetch user
$stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo '<div class="error">Usuário não encontrado.</div>';
    include __DIR__ . '/../includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

    if (!$name || !$email) {
        $error = 'Preencha nome e email.';
    } else {
        // Atualiza
        $stmt = $pdo->prepare('UPDATE users SET name = ?, email = ? WHERE id = ?');
        $stmt->execute([$name, $email, $id]);
        $success = 'Usuário atualizado com sucesso.';
        // refetch
        $stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<h2>Editar Usuário</h2>

<?php if ($error): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="flash"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<form method="post" action="/edit.php?id=<?php echo $user['id']; ?>" novalidate>
    <label for="name">Nome</label>
    <input id="name" name="name" type="text" value="<?php echo htmlspecialchars($user['name']); ?>" required>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

    <button type="submit">Salvar</button>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
