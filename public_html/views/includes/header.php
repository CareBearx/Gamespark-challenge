<?php
$page = basename($_SERVER['PHP_SELF']);
?>

<header>
    <div class="header-box">
        <img src="<?= $base_url ?>/assets/img/logo.png" alt="Kamado logo" class="logo">
        <h1 class="header-title">GAMESPARK</h1>
    </div>

    <nav class="navbar">
        <ul class="nav-menu">

            <li class="nav-item">
                <a class="nav-link <?= $page === 'index.php' ? 'active' : ''; ?>"
                   href="<?= $base_url ?>/index.php">
                    Home
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= $page === 'games.php' ? 'active' : ''; ?>"
                   href="<?= $base_url ?>/public_html/views/items/games.php">
                    Games
                </a>
            </li>

            <li class="nav-item">
                <?php if (!isset($_SESSION['user_id'])) : ?>
                    <a class="nav-link <?= $page === 'login.php' ? 'active' : ''; ?>"
                       href="<?= $base_url ?>/public_html/views/items/login.php">
                        Inloggen
                    </a>
                <?php else : ?>
                    <a class="nav-link <?= $page === 'logout.php' ? 'active' : ''; ?>"
                       href="<?= $base_url ?>/public_html/views/items/logout.php">
                        Uitloggen
                    </a>
                <?php endif; ?>
            </li>

        </ul>

        <div class="hamburger">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
    </nav>
</header>