<?php
session_start();
require_once 'db.php';
require_once 'logger.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    writeLog("Tentativa de login para o usuário: $username");

    try {
        $stmt = $pdo->prepare("SELECT * FROM lpa_users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_group'] = $user['user_group'];

            writeLog("Login bem-sucedido para o usuário: $username");

            header("Location: home.php");
            exit;
        } else {
            $error = "Incorrect username or password.";
            writeLog("Falha no login para o usuário: $username");
        }
    } catch (Exception $e) {
        $error = "Erro interno. Tente novamente mais tarde.";
        writeLog("Erro no login de $username: " . $e->getMessage());
    }
}
?>

<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<style>
.login-container {
    font-family: Arial, sans-serif;
    font-size: 1rem;
    line-height: 1.5;
    padding: 20px 15px;
    max-width: 400px;
    margin: 40px auto;
    box-sizing: border-box;
}

.login-container h2 {
    font-size: 1.5rem;
    font-weight: bold;
    text-align: center;
    margin-bottom: 1.5rem;
}

.login-container label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

.login-container input[type="text"],
.login-container input[type="password"] {
    width: 100%;
    padding: 10px;
    font-size: 1rem;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

.login-container .error {
    color: red;
    margin-bottom: 15px;
    text-align: center;
    font-weight: bold;
}

.login-container .button-green {
    background-color: #28a745;
    color: #fff;
    border: none;
    padding: 12px 20px;
    cursor: pointer;
    border-radius: 4px;
    font-size: 1.1rem;
    font-weight: 600;
    transition: background-color 0.3s ease;
    width: 100%;
}

.login-container .button-green:hover {
    background-color: #1e7e34;
}
</style>

<main>
    <div class="login-container">
        <h2>Login - LPA eComms</h2>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <label for="username">Username:</label>
            <input type="text" name="username" required placeholder="Enter your username">

            <label for="password">Password:</label>
            <input type="password" name="password" required placeholder="Enter your password">

            <button type="submit" class="button-green">Login</button>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>

