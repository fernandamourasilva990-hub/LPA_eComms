<?php
function writeLog($message) {
    $logDir = __DIR__ . '/log';
    $logFile = $logDir . '/lpalog.log';

    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }

    $date = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'IP desconhecido';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'User Agent desconhecido';
    $entry = "[$date] [$ip] [$userAgent] $message" . PHP_EOL;

    file_put_contents($logFile, $entry, FILE_APPEND);
}
?>
