<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LPA eComms</title> 
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .main-header {
            background: linear-gradient(135deg, #6b7280 0%, #9ca3af 50%, #d1d5db 100%);
            padding: 1.5rem 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
        }

        .main-header::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><defs><pattern id="circuit" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M10 10h20v20h-20z" fill="none" stroke="rgba(59,130,246,0.1)" stroke-width="0.5"/><circle cx="10" cy="10" r="1" fill="rgba(59,130,246,0.2)"/><circle cx="30" cy="30" r="1" fill="rgba(34,197,94,0.2)"/><path d="M10 10L30 30" stroke="rgba(59,130,246,0.1)" stroke-width="0.5"/></pattern></defs><rect width="200" height="200" fill="url(%23circuit)"/></svg>');
            opacity: 0.4;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .store-logo h1 {
            color: white;
            font-size: 2.2rem;
            font-weight: 800;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            letter-spacing: -0.5px;
        }

        .welcome-msg {
            color: #d1fae5;
            font-weight: 500;
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .store-logo h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <header class="main-header"> 
        <div class="header-container">
            <div class="store-logo">
                <h1>LPA eComms Store</h1>
            </div>
            <?php if (!empty($_SESSION['username'])): ?>
                <p class="welcome-msg">Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
            <?php endif; ?>
        </div>
    </header>
