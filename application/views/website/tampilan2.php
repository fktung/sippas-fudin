<div role="main" class="main">
	<section class="page-header page-header-color page-header-quaternary page-header-more-padding custom-page-header">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<h1>- <?= $kateg; ?> <span></span></h1>
				</div>
				<div class="col-lg-6">
					<ul class="breadcrumb pull-right">
						<li><a href="<?= base_url(); ?>">Home</a></li>
						<li class="active"><?= $kateg; ?></li>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<div class="container">
		<div class="row">
			<div class="col-lg-8 pt-1 pb-4 mb-3">
				<div class="owl-carousel owl-theme nav-bottom rounded-nav numbered-dots pl-1 pr-1" data-plugin-options="{'items': 1, 'loop': true, 'dots': true, 'nav': false}">
					<div>
						<div class="custom-step-item">
							<?php foreach ($isi as $key) {
								$date = strtotime($key->datetime);
								// date('d/M/Y h:i:s', $date);
								?>
							<article class="blog-post mt-4">
								<div class="row">
									<div class="col-sm-12 col-lg-4">
										<div class="blog-post-image-wrapper">
											<a href="<?= base_url("artikel-$key->id") ?>1">
												<?php if($key->image==""){ ?>
													<img src="<?= base_url("assets")?>/assets/images/sda.png" alt="" class="img-fluid rounded mb-4" style="width: 150px; height: 150px;" href="<?= base_url("artikel-$key->id") ?>1">
												<?php } else {?>
													<img src="<?= base_url("assets/assets/images/profil/$key->image")?>" alt="" class="img-fluid rounded mb-4" style="width: 150px; height: 150px;" href="<?= base_url("artikel-$key->id") ?>1">
												<?php } ?>
											</a>
											<span class="blog-post-date background-color-primary text-color-light font-weight-bold">
												<?= date('d', $date) ?><span class="month-year font-weight-light"><?= date('M', $date)."-".substr(date('Y',$date),2,2) ?></span>
											</span>
										</div>
									</div>
									<div class="col-sm-12 col-lg-8">
										<h4 class="font-weight-bold"><a href="<?= base_url("artikel-$key->id") ?>1"><?= $key->nama ?></a></h4>
										<hr class="solid mt-1 mb-1">
										<?= substr($key->deskripsi, 0 , 150); ?>
									</div>
								</div>
							</article>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>