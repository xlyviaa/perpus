<?php
  if (isset($_GET['page'])) {
    $page=$_GET['page'];
    
    if (isset($_GET['file'])) {
    $page=$_GET['file'];
  }
}else{
  $page="dashboard";
}
 
?>
 <body>
    <div class="container-scroller">
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item nav-profile border-bottom">
            <a href="#" class="nav-link flex-column">
              <div class="nav-profile-image">
                <img src="assets/images/faces/face1.jpg" alt="profile" />
                <!--change to offline or busy as needed-->
              </div>
              <div class="nav-profile-text d-flex ml-0 mb-3 flex-column">
                <span class="font-weight-semibold mb-1 mt-2 text-center">desvia</span>
                <span class="text-secondary icon-sm text-center">siswa</span>
              </div>
            </a>
          </li>
          <li class="nav-item pt-3">
            <a class="nav-link d-block" href="index.php">
              <img class="sidebar-brand-logo" src="assets/images/logo.svg" alt="" />
              <img class="sidebar-brand-logomini" src="assets/images/logo-mini.svg" alt="" />
              <div class="small font-weight-light pt-1">Responsive Dashboard</div>
            </a>
            <form class="d-flex align-items-center" action="#">
              <div class="input-group">
                <div class="input-group-prepend">
                  <i class="input-group-text border-0 mdi mdi-magnify"></i>
                </div>
                <input type="text" class="form-control border-0" placeholder="Search" />
              </div>
            </form>
          </li>
          <li class="pt-2 pb-1">
            <span class="nav-item-head">Template page</span>
          </li>
          <li class="nav-item
           <?php if ($page == "dashboard"): ?>
            active
            <?php endif ?>
          ">
           
            <a class="nav-link" href="?page=dashboard">
              <i class="mdi mdi-compass-outline menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
            </li>
            <li class="nav-item
            <?php if ($page == "profile"): ?>
            active
            <?php endif ?>
            ">
            
            <a class="nav-link" href="?page=profile">
              <i class="mdi mdi-account menu-icon"></i>
              <span class="menu-title">profile</span>
            </a>
          </li>
          <li class="nav-item
          <?php if ($page == "cari_buku"): ?>
            active
          <?php endif ?>
          ">
            <a class="nav-link" href="?page=cari_buku">
              <i class="mdi mdi-book-search-outline menu-icon"></i>
              <span class="menu-title">cari buku</span>
            </a>
          </li>
          <li class="nav-item
          <?php if ($page == "rak"): ?>
            active
            <?php endif ?>
          ">
            <a class="nav-link" href="?page=rak">
              <i class="mdi mdi-book-multiple menu-icon"></i>
              <span class="menu-title">kelola rak</span>
            </a>
          </li>
          <li class="nav-item 
          <?php if ($page == "buku"): ?>
            active
          <?php endif ?>
          ">
            <a class="nav-link" href="?page=buku">
              <i class="mdi mdi-book-search-outline menu-icon"></i>
              <span class="menu-title">kelola buku</span>
            </a>
          </li>
          <li class="nav-item
          <?php if ($page == "sirkulasi"): ?>
            active
            <?php endif ?>
          ">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <i class="mdi mdi-crosshairs-gps menu-icon"></i>
              <span class="menu-title">sirkulasi</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item">
                
                  <a class="nav-link
                  <?php if ($page == "peminjaman"): ?>
                  active
                 <?php endif ?>
              " href="?page=peminjaman">peminjaman</a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php if ($page == "pengembalian"): ?>
                 active 
                  <?php endif ?>" href="?page=pengembalian">pengembalian</a>
                </li>

                <li class="nav-item">
               
                  <a class="nav-link <?php if ($page == "riwayat_transaksi"): ?>
                  active
                  <?php endif ?>
                
                  " href="?page=riwayat_transaksi">riwayat transaksi</a>
                </li>
              </ul>
            </div>
          </li>
          <li class="nav-item
           <?php if ($page == "data_anggota"): ?>
            active
            <?php endif ?>
          ">
            <a class="nav-link" href="?page=data_anggota">
              <i class="mdi mdi-account-group menu-icon"></i>
              <span class="menu-title">data anggota</span>
            </a>
          </li>
          <li class="nav-item
          <?php if ($page == "data_petugas"): ?>
            active
            <?php endif ?>
          ">
            <a class="nav-link" href="?page=data_petugas">
              <i class="mdi mdi-account-multiple menu-icon"></i>
              <span class="menu-title">data petugas</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="http://bootstrapdash.com/demo/plus-free/documentation/documentation.html" target="_blank">
              <i class="mdi mdi-file-document menu-icon"></i>
              <span class="menu-title">laporan</span>
            </a>
          </li>
        </ul>
      </nav>
      <!-- partial -->