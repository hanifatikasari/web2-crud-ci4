<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <!-- Toggle Sidebar -->
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <a class="navbar-brand ps-3" href="#">Penjualan</a>

     <!-- SEARCH BAR -->
    <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3" action="/search" method="get">
      <div class="input-group">
        <input name="q" class="form-control" type="text" placeholder="Search..." aria-label="Search" value="<?= esc(service('request')->getGet('q')) ?>">
        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
      </div>
    </form>
</nav>
