<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="index.php?hal=home">MY PROFIL</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php?hal=home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?hal=about">About Me</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?hal=kontak">Contact</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            My Studies
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="index.php?hal=level">Level</a></li>
            <li><a class="dropdown-item" href="index.php?hal=studies">Studies</a></li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>

        <?php session_start(); ?>

        <?php if (!isset($_SESSION['USERS'])): ?>

          <li class="nav-item">
            <a class="nav-link" href="index.php?hal=login">Login</a>
          </li>

        <?php else: ?>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">

              <?= $_SESSION['USERS']['username']; ?>
              -
              <?= $_SESSION['USERS']['role']; ?>

            </a>

            <ul class="dropdown-menu">

              <li>
                <a class="dropdown-item" href="#">
                  Profile
                </a>
              </li>

              <?php if ($_SESSION['USERS']['role'] == 'admin'): ?>

                <li>
                  <a class="dropdown-item" href="#">
                    Kelola User
                  </a>
                </li>

              <?php endif; ?>

              <li>
                <hr class="dropdown-divider">
              </li>

              <li>
                <a class="dropdown-item" href="logout.php">
                  Logout
                </a>
              </li>

            </ul>
          </li>

        <?php endif; ?>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>