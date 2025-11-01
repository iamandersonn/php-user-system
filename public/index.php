<?php
require_once __DIR__ . '/../config/db.php';
session_start();
$page_title = 'Entrar';
include __DIR__ . '/../includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Preencha email e senha.';
    } else {
        $stmt = $pdo->prepare('SELECT id, password, name FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: /dashboard.php');
            exit;
        } else {
            $error = 'Email ou senha incorretos.';
        }
    }
}
?>

<h2>Login</h2>

<?php if ($error): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="post" action="/index.php" novalidate>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" required>

    <label for="password">Senha</label>
    <input id="password" name="password" type="password" required>

    <button type="submit">Entrar</button>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
