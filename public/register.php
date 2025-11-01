<?php
require_once __DIR__ . '/../config/db.php';
session_start();
$page_title = 'Registrar';
include __DIR__ . '/../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (!$name || !$email || !$password) {
        $error = 'Preencha todos os campos.';
    } elseif ($password !== $password_confirm) {
        $error = 'As senhas não coincidem.';
    } else {
        // Verifica se email já existe
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email já cadastrado.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hash]);
            $success = 'Cadastro realizado com sucesso. Você pode entrar agora.';
        }
    }
}
?>

<h2>Registrar</h2>

<?php if ($error): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="flash"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<form method="post" action="/register.php" novalidate>
    <label for="name">Nome</label>
    <input id="name" name="name" type="text" required>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" required>

    <label for="password">Senha</label>
    <input id="password" name="password" type="password" required>

    <label for="password_confirm">Confirme a senha</label>
    <input id="password_confirm" name="password_confirm" type="password" required>

    <button type="submit">Registrar</button>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
