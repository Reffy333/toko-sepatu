
<!-- Page Wrapper -->
<div id="wrapper">

  <!-- Sidebar -->
  <ul class="navbar-nav bg-success sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url(); ?>">
      <div class="sidebar-brand-icon rotate-n-10">
        <img class="img-profile" width="65px" src="<?= base_url(); ?>assets/img/logo.jpg" alt="">
      </div>
       <div class="sidebar-brand-text text-left ml-2">
       
    <span class="store-name">SHOES STORE</span><br>
    <sup class="store-role">PEMILIK</sup>
  </div> 
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
      <a class="nav-link" href="<?= base_url(); ?>home/index">
        <i class="far fa-fw fa-hospital"></i>
        <span>DASHBOARD</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
      DATA MASTER
    </div>


    <!-- Nav User -->
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>petugas">
        <i class="fas fa-fw fa-user-nurse"></i>
        <span>DATA PETUGAS</span></a>
    </li>

    <!-- Nav Kategori -->
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>kategori">
        <i class="fas fa-fw fa-bars"></i>
        <span>DATA KATEGORI</span></a>
    </li>

    <!-- Nav Brand -->
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>Brand">
        <i class="fas fa-fw fa-users"></i>
        <span>DATA BRAND</span></a>
    </li>

    <!-- Nav Barang -->
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>sepatu">
        <i class="fas fa-fw fa-pills"></i>
        <span>DATA SEPATU</span></a>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
      Laporan
    </div>

    <!-- Nav Item - Tables -->
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>laporan">
        <i class="fas fa-fw fa-file-code"></i>
        <span>Laporan</span></a>
    </li>
    <!-- Nav Item - Tables -->
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>About">
        <i class="fas fa-fw fa-user-ninja"></i>
        <span>About</span></a>
    </li>

    <!-- Heading -->
    <div class="sidebar-heading">
      Akses
    </div>
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>login/logout">
        <i class="fas fa-fw fa-lock"></i>
        <span>LogOut</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
      <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

  </ul>
  <!-- End of Sidebar -->
