<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
    /* Container para centralizar e limitar largura */
    .container {
        max-width: 1200px; /* largura máxima para todas as páginas */
        margin: 0 auto;
        padding: 0 20px; /* espaçamento horizontal */
        box-sizing: border-box;
    }

    nav {
        background-color: #333;
        padding: 10px 0; /* apenas vertical para dar espaço dentro do container */
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    nav ul {
        list-style: none;
        display: flex;
        align-items: center;
        margin: 0;
        padding: 0;
        flex-wrap: wrap;
    }

    nav li {
        margin-right: 20px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    nav li:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(255, 255, 255, 0.2);
    }

    nav a {
        color: white;
        text-decoration: none;
        font-weight: bold;
    }

    nav li.search-li {
        margin-right: auto;
    }

    nav form.search-form {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    nav input[type="text"] {
        padding: 6px 10px;
        border-radius: 4px 0 0 4px;
        border: none;
        width: 200px;
        font-size: 14px;
        box-sizing: border-box;
    }

    nav button {
        min-width: 80px;
        height: 36px;
        padding: 6px 12px;
        background-color: #555;
        color: white;
        border: none;
        border-radius: 0 4px 4px 0;
        cursor: pointer;
        font-weight: bold;
        font-size: 14px;
        transition: background-color 0.3s ease;
        display: inline-flex;
        justify-content: center;
        align-items: center;
    }

    nav button:hover {
        background-color: #777;
    }

    .welcome {
        color: white;
        font-weight: normal;
    }

    .logout-link {
        color: #ff9999;
        text-decoration: none;
        font-weight: bold;
        margin-left: 5px;
    }

    .auth-links a {
        color: white;
        margin-right: 10px;
        font-weight: bold;
        text-decoration: none;
    }

    @media (max-width: 600px) {
        nav ul {
            flex-direction: column;
            align-items: flex-start;
        }

        nav li {
            margin-bottom: 10px;
        }

        nav form.search-form {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            width: 100%;
        }

        nav input[type="text"] {
            width: 100%;
            border-radius: 4px;
        }

        nav form.search-form button {
            width: 100%;
            border-radius: 4px;
            min-width: unset;
            height: 40px;
        }
    }
</style>

<nav>
    <div class="container">
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="catalog.php">Catalog</a></li>
            <li><a href="cart.php">Cart</a></li>

            <li class="search-li">
                <form action="catalog.php" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search...">
                    <button type="submit">🔍</button>
                </form>
            </li>

            <?php if (isset($_SESSION['username'])): ?>
                <li class="welcome">
                    Welcome, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong> |
                    <a href="logout.php" class="logout-link">Logout</a>
                </li>
            <?php else: ?>
                <li class="auth-links">
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

