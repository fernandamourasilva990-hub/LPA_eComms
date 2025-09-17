<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LPA eComms</title>
    <style>
        body {
            margin: 0;
            padding-bottom: 70px; /* espaço para o footer */
            font-family: Arial, sans-serif;
        }

        main {
            padding: 20px;
        }

        .custom-footer {
            text-align: center;
            padding: 15px 10px;
            background: #333;
            color: white;
            border-radius: 0 0 8px 8px;
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        .custom-footer a {
            color: white; /* links em branco */
            text-decoration: none;
            font-size: 14px;
            font-family: Arial, sans-serif;
            margin: 0 5px;
        }

        .custom-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <main>
        <!-- Conteúdo principal aqui -->
    </main>

    <footer class="custom-footer">
        <p>Copyright &copy; <?= date('Y') ?> LPA eComms. All rights reserved.</p>
        <p>
            <a href="privacy.php">Privacy Policy</a> | 
            <a href="terms.php">Terms and Conditions</a>
        </p>
    </footer>

</body>
</html>
