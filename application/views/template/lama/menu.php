<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?=base_url('home');?>">
        <div class="sidebar-brand-icon rotate-n-15">
          <i class="fas fa-truck"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Admin <sup>TPA</sup></div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Dashboard -->
      <li class="nav-item <?php if($this->uri->uri_string() == 'home') { echo 'active'; }?>">
        <a class="nav-link" href="<?=base_url('home');?>">
          <i class="fas fa-fw fa-home"></i>
          <span>Dashboard</span></a>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Heading -->
      <div class="sidebar-heading">
        Master
      </div>

      <!-- Nav Item - Pemilik -->
      <li class="nav-item <?php if($this->uri->uri_string() == 'pemilik') { echo 'active'; }?>">
        <a class="nav-link" href="<?=base_url('pemilik');?>">
          <i class="fas fa-fw fa-id-card-alt"></i>
          <span>Wajib Retribusi</span></a>
      </li>
	  <!-- Nav Item - Truck -->
      <li class="nav-item <?php if($this->uri->uri_string() == 'truck') { echo 'active'; }?>">
        <a class="nav-link" href="<?=base_url('truck');?>">
          <i class="fas fa-fw fa-truck"></i>
          <span>Truck</span></a>
      </li>
	  <!-- Nav Item - Sumber Sampah -->
      <li class="nav-item <?php if($this->uri->uri_string() == 'sbsampah') { echo 'active'; }?>">
        <a class="nav-link" href="<?=base_url('sbsampah');?>">
          <i class="fas fa-fw fa-trash"></i>
          <span>Trayek Truk</span></a>
      </li>
	  <!-- Nav Item - Tarif -->
      <li class="nav-item <?php if($this->uri->uri_string() == 'tarif') { echo 'active'; }?>">
        <a class="nav-link" href="<?=base_url('tarif');?>">
          <i class="fas fa-fw fa-money-bill"></i>
          <span>Tarif</span></a>
      </li>
	  
	  <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Heading -->
      <div class="sidebar-heading">
        Transaksi
      </div>
	  
	  <!-- Nav Item - Top Up -->
      <li class="nav-item <?php if($this->uri->uri_string() == 'penimbangan') { echo 'active'; }?>">
        <a class="nav-link" href="<?=base_url('penimbangan');?>">
          <i class="fas fa-fw fa-balance-scale"></i>
          <span>Penimbangan</span></a>
      </li>	  
	  
	  <!-- Nav Item - Top Up -->
      <li class="nav-item <?php if($this->uri->uri_string() == 'topup') { echo 'active'; }?>">
        <a class="nav-link" href="<?=base_url('topup');?>">
          <i class="fas fa-fw fa-wallet"></i>
          <span>Top Up</span></a>
      </li>
      
      <!--adie-->
      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Heading -->
      <div class="sidebar-heading">
        Pengaturan
      </div>
	  
	  <!-- Nav Item - Top Up -->
      <li class="nav-item <?php if($this->uri->uri_string() == 'level') { echo 'active'; }?>">
        <a class="nav-link" href="<?=base_url('level');?>">
          <i class="fas fa-fw fa-cogs"></i>
          <span>Hak Akses</span></a>
      </li>	
      
      <!-- Nav Item - Top Up -->
      <li class="nav-item <?php if($this->uri->uri_string() == 'userlogin') { echo 'active'; }?>">
        <a class="nav-link" href="<?=base_url('userlogin');?>">
          <i class="fas fa-fw fa-user"></i>
          <span>Pengguna</span></a>
      </li>	
      <!--adie-->

      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block">

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>