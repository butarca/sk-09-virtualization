<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container-fluid p-0">
    <div class="row w-100 m-0">

      <div class="col d-flex align-items-center p-0">
        <a class="navbar-brand font-weight-bold" href="<?= BASE_URL ?>">ThreadIt</a>
      </div>

      <form class="col d-flex align-items-center p-0 mb-0" action="<?= BASE_URL ?>search" method="get">
        <input class="form-control rounded-pill" type="search" name="q" placeholder="Search ThreadIt" aria-label="Search ThreadIt"/>
      </form>

      <div class="col d-flex justify-content-end align-items-center p-0">
        <?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $navbarUsername = isset($_SESSION["user"]) ? $_SESSION["user"]["username"] : null;
        ?>
        <?php if (!$navbarUsername): ?>
          <a class="btn btn-outline-primary me-2 mx-2" href="<?= BASE_URL ?>user/login">Log In</a>
          <a class="btn btn-primary me-2 mx-2" href="<?= BASE_URL ?>user/register">Sign Up</a>
          <div class="dropdown">
            <button class="btn rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-three-dots" style="font-size: 1.5rem;"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-right">
              <div class="dropdown-item">
                <i class="bi bi-pencil"></i>
                <a class="text-decoration-none text-reset" href="<?= BASE_URL ?>user/login">Log In</a>
              </div>
              <div class="dropdown-item">
                <i class="bi bi-person-plus"></i>
                <a class="text-decoration-none text-reset" href="<?= BASE_URL ?>user/register">Sign Up</a>
              </div>
              <div class="dropdown-item">
                <i class="bi bi-toggle-on"></i>
                <a class="text-decoration-none text-reset" href="#">Display mode</a>
              </div>
            </div>
          </div>
        <?php else: ?>
          <p class="mb-0 mx-2">Hello <?php echo htmlspecialchars($navbarUsername); ?>!</p>
          <div class="dropdown">
            <button class="btn rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-three-dots" style="font-size: 1.5rem;"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-right">
              <div class="dropdown-item">
                <i class="bi bi-person"></i>
                <a class="text-decoration-none text-reset" href="<?= BASE_URL ?>user/profile?qUser=<?= htmlspecialchars($navbarUsername) ?>">Account</a>
              </div>
              <div class="dropdown-item">
                <i class="bi bi-gear"></i>
                <a class="text-decoration-none text-reset" href="<?= BASE_URL ?>user/settings">Settings</a>
              </div>
              <div class="dropdown-item">
                <i class="bi bi-box-arrow-left"></i>
                <a class="text-decoration-none text-reset" href="<?= BASE_URL ?>user/logout">Logout</a>
              </div>
              <div class="dropdown-item">
                <i class="bi bi-toggle-on"></i>
                <a class="text-decoration-none text-reset" href="<?= BASE_URL ?>user/profile">Display mode</a>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</nav>