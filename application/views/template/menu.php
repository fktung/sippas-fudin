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
	  
	  <!-- Query Menu -->
	  <?php
		$level = $this->session->userdata('level');
		$querymenu = "SELECT menu_header.menu_header_id, menu_header.menu_header_name
					  FROM menu_header JOIN menu_access
					  ON menu_header.menu_header_id = menu_access.menu_header_id
					  WHERE menu_access.level_id = $level
					  GROUP BY menu_header.menu_header_id
					  ORDER BY menu_access.menu_header_id ASC";
		$menu = $this->db->query($querymenu)->result_array();
		//var_dump($menu);
		//die;
	  ?>
	  
	  <!-- Loop Menu -->
	  <?php foreach ($menu as $m) : ?>
      <div class="sidebar-heading">
			<?= $m['menu_header_name']; ?>
      </div>
	  
	  <!-- SUB MENU -->
	  
	  <?php
		$menuid = $m['menu_header_id'];
		$querysub = "SELECT *
					 FROM menu_sub 
					 JOIN menu_header ON menu_sub.menu_header_id = menu_header.menu_header_id
					 JOIN menu_access ON menu_access.sub_id = menu_sub.sub_id
					 WHERE menu_sub.menu_header_id = $menuid
					 AND menu_access.level_id = $level
					 AND is_active = 1";
		$submenu = $this->db->query($querysub)->result_array();
	  ?>
	  
		<?php foreach ($submenu as $sm) : ?>
		<?php if ($title1 == $sm['title']) : ?>
			<li class="nav-item active">
			<?php else : ?>
			<li class="nav-item">
			<?php endif; ?>
				<a class="nav-link" href="<?=base_url($sm['url']);?>">
				<i class="<?= $sm['icon']; ?>"></i>
				<span><?= $sm['title'] ?></span></a>
			</li>
		<?php endforeach; ?>
	  
		<!-- Divider -->
      <hr class="sidebar-divider">
	  <?php endforeach; ?>
	  
      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>