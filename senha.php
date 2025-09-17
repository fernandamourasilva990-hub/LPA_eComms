<?php
// Gera a senha criptografada
$senha = '123456'; // Você pode trocar por outra senha
$hash = password_hash($senha, PASSWORD_DEFAULT);

echo "Senha criptografada: " . $hash;
?>
