<?php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /index.php');
    exit;
}
$page_title = 'Dashboard';
include __DIR__ . '/../includes/header.php';

// Fetch users
$stmt = $pdo->query('SELECT id, name, email, created_at FROM users ORDER BY id DESC');
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>

<a href="/register.php">Criar novo usuário</a>

<table>
    <thead>
        <tr><th>ID</th><th>Nome</th><th>Email</th><th>Criado em</th><th>Ações</th></tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['name']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><?php echo $u['created_at']; ?></td>
                <td class="actions">
                    <a href="/edit.php?id=<?php echo $u['id']; ?>">Editar</a>
                    <a href="/delete.php?id=<?php echo $u['id']; ?>" onclick="return confirm('Excluir este usuário?')">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>
