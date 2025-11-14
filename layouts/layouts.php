<?php
function renderLayout($title, $content) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>
<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($title) ?></title>

    <!-- Bootstrap -->
    <link 
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
      rel="stylesheet">
    <script 
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <!-- Bootstrap Icons -->
    <link 
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" 
      rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
  </head>

  <body>
    <!-- HEADER -->
    <header class="navbar navbar-dark bg-dark shadow-sm sticky-top">
      <div class="container d-flex justify-content-between align-items-center">
        <a href="../user/dashboard.php" class="navbar-brand d-flex align-items-center">
          <i class="bi bi-film me-2"></i>
          <strong>HacaaMovie</strong>
        </a>
        <div class="d-flex align-items-center text-white">
          <?php if (!empty($_SESSION['user'])): ?>
            <span class="me-3">
              👋 Selamat datang, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>
              <?php if (!empty($_SESSION['level'])): ?>
                (<?= htmlspecialchars(ucfirst($_SESSION['level'])) ?>)
              <?php endif; ?>
            </span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">
              <i class="bi bi-box-arrow-left"></i> Logout
            </a>
          <?php else: ?>
            <a href="../login.php" class="btn btn-outline-light btn-sm">
              <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
          <?php endif; ?>
        </div>
      </div>
    </header>

    <!-- CONTENT -->
    <main class="container py-4">
      <?= $content ?>
    </main>

    <!-- FOOTER -->
    <footer class="text-center text-body-secondary py-4 border-top mt-auto">
      <div class="container">
        <p>&copy; <?= date('Y') ?> HacaaMovie — All rights reserved.</p>
      </div>
    </footer>
  </body>
</html>
<?php
}
?>
