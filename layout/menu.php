<nav class="navbar navbar-expand-lg navbar-dark bg-primary rounded shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php?hal=home">My Profile</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php?hal=home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?hal=about">About Me</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?hal=kontak">Contact Me</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">My Studies</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?hal=level">Level</a></li>
                        <li><a class="dropdown-item" href="index.php?hal=studies">Studies</a></li>
                    </ul>
                </li>
            </ul>

            <ul class="navbar-nav">
                <?php if (!isset($_SESSION['USERS'])): ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?hal=login">Login</a></li>
                <?php else: ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= htmlspecialchars($_SESSION['USERS']['username']) ?> (<?= htmlspecialchars($_SESSION['USERS']['role'] ?? 'user') ?>)
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>