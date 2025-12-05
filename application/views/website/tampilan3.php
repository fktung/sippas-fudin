<div role="main" class="main">
	<section class="page-header page-header-color page-header-quaternary page-header-more-padding custom-page-header">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
																	<h1>- GALERI <span></span></h1>
									</div>
				<div class="col-lg-6">
					<ul class="breadcrumb pull-right">
						<li><a href="<?= base_url() ?>">Home</a></li>
						<li class="active">Galeri</li>
											</ul>
				</div>
			</div>
		</div>
	</section>
	<div class="container">
		<div class="row">
			<div class="col-lg-12 pt-1 pb-4 mb-3">
        		<div class="row mt-md mb-xl">
					  		<?php foreach ($isi as $key) {?>
					  		<div class="col-md-3">
							  	<img class="materialboxed" width="250" height="150" src="<?= base_url("assets/assets/images/profil/$key->image") ?>">
							  	<p style="text-align: center;"><?= $key->nama ?></p>
							</div>
						<?php } ?>
					</div>
			</div>
		</div>
	</div>
</div>