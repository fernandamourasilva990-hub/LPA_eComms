<?php
session_start();
require_once 'db.php';

$message = '';
$showForm = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['cancel'])) {
        header('Location: index.php');
        exit;
    }

    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$first_name || !$last_name || !$email || !$phone || !$username || !$password || !$confirm_password) {
        $message = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM lpa_customers WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $message = "Username already exists. Please choose another.";
        } else {
            try {
                $pdo->beginTransaction();

                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO lpa_customers (first_name, last_name, email, phone, username, password) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$first_name, $last_name, $email, $phone, $username, $hashed_password]);

                $user_id = $pdo->lastInsertId();

                $user_group = 'customer';
                $stmt2 = $pdo->prepare("INSERT INTO lpa_users (user_id, username, password, user_group) VALUES (?, ?, ?, ?)");
                $stmt2->execute([$user_id, $username, $hashed_password, $user_group]);

                $pdo->commit();

                $message = "User registered successfully! <a href='login.php'>Click here to log in.</a>";
                $showForm = false;

            } catch (PDOException $e) {
                $pdo->rollBack();
                $message = "Error registering user: " . $e->getMessage();
            }
        }
    }
}
?>

<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<main class="register-container">
    <h1>Register</h1>

    <?php if ($message): ?>
        <p class="<?= $showForm ? 'message' : 'success' ?>"><?= $message ?></p>
    <?php endif; ?>

    <?php if ($showForm): ?>
    <form method="POST" action="register.php">
        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($first_name ?? '') ?>" required />

        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($last_name ?? '') ?>" required />

        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required />

        <label for="phone">Phone Number:</label>
        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($phone ?? '') ?>" required />

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($username ?? '') ?>" required />

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required />

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required />

        <div class="button-group">
            <button type="submit" name="register" class="btn-primary">Register</button>
            <button type="submit" name="cancel" class="btn-secondary">Cancel</button>
        </div>
    </form>
    <?php endif; ?>
</main>

<style>
.register-container {
    font-family: Arial, sans-serif;
    font-size: 1rem;
    line-height: 1.5;
    padding: 20px 15px;
    max-width: 800px;
    margin: 40px auto;
    box-sizing: border-box;
}

.register-container h1 {
    font-size: 2rem;
    margin-bottom: 20px;
}

.register-container label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
}

.register-container input[type="text"],
.register-container input[type="email"],
.register-container input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
    font-size: 1rem;
}

.register-container .button-group {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.register-container .btn-primary {
    flex: 1;
    padding: 10px; /* 🔹 botões menores */
    background-color: #28a745; /* 🔹 verde */
    color: white;
    border: none;
    font-size: 1rem;
    border-radius: 6px;
    cursor: pointer;
}

.register-container .btn-primary:hover {
    background-color: #218838;
}

.register-container .btn-secondary {
    flex: 1;
    padding: 10px; /* 🔹 botões menores */
    background-color: #6c757d;
    color: white;
    border: none;
    font-size: 1rem;
    border-radius: 6px;
    cursor: pointer;
}

.register-container .btn-secondary:hover {
    background-color: #565e64;
}

.register-container .message {
    color: red;
    font-weight: bold;
}

.register-container .success {
    color: green;
    font-weight: bold;
}
</style>

<?php include 'footer.php'; ?>

