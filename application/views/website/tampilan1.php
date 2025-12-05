<div role="main" class="main">
	<section class="page-header page-header-color page-header-quaternary page-header-more-padding custom-page-header">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<h1>- <?= $isi->nama; ?> <span></span></h1>
				</div>
				<div class="col-lg-6">
					<ul class="breadcrumb pull-right">
						<li><a href="<?= base_url() ?>">Home</a></li>
						<li><a href="#">Tentang</a></li>
						<li class="active"><?= $isi->nama ?> </li>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<div class="container">
		<div class="row">
			<?php if($isi->image!=""){ ?>
			<center>			
			<div class="col-lg-12 pt-1 pb-4 mb-3">
				<img width="50%" src="<?= base_url('assets/assets/images/profil/').$isi->image ?>">
			</div>
			</center>
			<?php } ?>
			<div class="col-lg-12 pt-1 pb-4 mb-3">
				<?= $isi->deskripsi; ?>
			</div>
		</div>
	</div>
</div>