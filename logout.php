<?php
session_start();
require_once 'logger.php';

// Registrar logout do usuário atual (ou desconhecido)
$username = $_SESSION['username'] ?? 'desconhecido';
writeLog("Usuário '$username' fez logout.");

// Limpar dados da sessão
$_SESSION = [];

// Apagar cookie da sessão, se usado
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruir sessão
session_destroy();

// Redirecionar para home.php
header("Location: home.php");
exit;
