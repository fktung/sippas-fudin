<div role="main" class="main">
	<div class="slider-container rev_slider_wrapper" style="height: 100%;">
		<div id="revolutionSlider" class="slider rev_slider manual" data-version="5.4.7">
			<ul>
										<li data-transition="fade">
							<img src="<?= base_url('assets/assets/images/slide/').$slider[0]['img']; ?>" alt="" data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="1" class="rev-slidebg">
							<li data-transition="fade">
								<img src="<?= base_url('assets/assets/images/slide/').$slider[1]['img']; ?>" alt="" data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="1" class="rev-slidebg">
								<h1 class="tp-caption custom-secondary-font font-weight-bold text-color-light"
								data-x="['left','left','left','left']" data-hoffset="['30','30','30','30']"
								data-y="center" data-voffset="['-24','-24','-24','8']"
								data-start="1500"
								data-transform_in="y:[-300%];opacity:0;s:500;" style="font-size: 24px;">Selamat Datang,</h1>

								<h1 class="tp-caption custom-secondary-font font-weight-bold text-color-light"
								data-x="['left','left','left','left']" data-hoffset="['30','30','30','30']"
								data-y="center" data-voffset="['0','0','0','32']"
								data-start="1700"
								data-transform_in="y:[-300%];opacity:0;s:500;" style="font-size: 24px;">di Website Kami.</h1>
							</li>
						</li>
										<li data-transition="fade">
							<img src="<?= base_url('assets/assets/images/slide/').$slider[2]['img']; ?>" alt="" data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="1" class="rev-slidebg">
							<li data-transition="fade">
								<img src="<?= base_url('assets/assets/images/slide/').$slider[3]['img']; ?>" alt="" data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="1" class="rev-slidebg">
								<h1 class="tp-caption custom-secondary-font font-weight-bold text-color-light"
								data-x="['left','left','left','left']" data-hoffset="['30','30','30','30']"
								data-y="center" data-voffset="['-24','-24','-24','8']"
								data-start="1500"
								data-transform_in="y:[-300%];opacity:0;s:500;" style="font-size: 24px;">Dinas Lingkungan Hidup dan Kebersihan</h1>

								<h1 class="tp-caption custom-secondary-font font-weight-bold text-color-light"
								data-x="['left','left','left','left']" data-hoffset="['30','30','30','30']"
								data-y="center" data-voffset="['0','0','0','32']"
								data-start="1700"
								data-transform_in="y:[-300%];opacity:0;s:500;" style="font-size: 24px;">Pemerintah Kabupaten Sidoarjo</h1>
							</li>
						</li>
			</ul>
		</div>
	</div>
	<section class="looking-for custom-position-1 mb-4">
		<div class="container custom-md-border-top">
			<div class="row align-items-center">
				<div class="col-md-7 col-lg-7">
					<div class="looking-for-box">
						<h2 class="text-6">- <span class="text-2 custom-secondary-font">DLHK</span><br>
						PEMERINTAH KABUPATEN SIDOARJO</h2>
						<p>Jl. Raya Siwalan Panji No. 36 , Buduran, Kabupaten Sidoarjo, Jawa Timur</p>
					</div>
				</div>
				<div class="col-md-5 d-flex justify-content-md-end mb-4 mb-md-0">
					<a class="text-decoration-none" href="#" target="_blank" title="Call Us Now">
						<span class="custom-call-to-action">
							<span class="action-title text-color-primary">Hubungi Kami</span>
							<span class="action-info text-color-light">(031) 8963184, 8946551</span>
							<span class="action-info text-color-light"> dlhk.sidoarjokab@gmail.com</span>
						</span>
					</a>
				</div>
			</div>
		</div>
	</section>
	<br class="clearfix" />
	<div class="container mb-4">
		<div class="row">
			<div class="col-md-12 center">
			<div class="heading heading-border heading-middle-border heading-middle-border-center">
			<h1><strong>LAYANAN</strong></h1>
			</div>
			</div>
		</div>
		<div class="row mt-md mb-xl">
			<?php foreach ($isi as $key) { 
				if($key->image!=""){
					$linkgb = base_url("assets/assets/images/profil/$key->image");
				}elseif ($key->image=="") {
					$linkgb = base_url("assets/assets/images/sda.png");
				}

				?>
			<div class="col-md-4">
				<div class="thumb-info custom-thumb-info-4">
				<div class="thumb-info-wrapper"><img src="<?= $linkgb; ?>" class="img-responsive"></div>
				<div class="thumb-info-caption custom-box-shadow">
				<div class="thumb-info-caption-text">
				<h4 class="text-center"><a href="<?= base_url("artikel-$key->id".'1') ?>" class="text-color-dark" target="blank"><?= $key->nama ?></a></h4>
				<p class="justify"><?= substr($key->deskripsi, 0, 50) ?></p>
				</div>
				</div>
				</div>
			</div>
			<?php } ?>
		</div>
	</div>
	<div class="clearfix"></div>
	<div class="clearfix"></div>
	<div class="container mb-4">
		<div class="row">
			<div class="col-md-12 center">
			<div class="heading heading-border heading-middle-border heading-middle-border-center">
			<h1><strong>BERITA</strong></h1>
			</div>
			</div>
		</div>
		<div class="row mt-md mb-xl">
			<div class="blog-post col-md-12">
				<?php foreach ($berita as $key) {
					$c="";
					$c2="";
				if($key->image!=""){
					$linkgb = base_url("assets/assets/images/profil/$key->image");
				}elseif ($key->image=="") {
					$linkgb = base_url("assets/assets/images/sda.png");
					$c="<center>";
					$c2="</center>";					
				}
				$date = strtotime($key->datetime);
				?>
				<article class="blog-post col">
					<div class="row">
						<div class="col-sm-12 col-lg-4">
							<div class="blog-post-image-wrapper">
								<?= $c ?><a href="<?= base_url("artikel-$key->id") ?>1"><img src="<?= $linkgb ?>" alt="" class="img-fluid mb-4" style="height: 150px;"></a><?= $c2 ?>
								<span class="blog-post-date background-color-primary text-color-light font-weight-bold">
									<?= date('d', $date) ?><span class="month-year font-weight-light"><?= date('M', $date)."-".substr(date('Y',$date),2,2) ?></span>
								</span>
							</div>
						</div>
						<div class="col-sm-12 col-lg-8">
							<h4 class="font-weight-bold"><a href="<?= base_url("artikel-$key->id") ?>1" style='text-align:justify;'><?= $key->nama ?></a></h4>
							<hr class="solid mt-1 mb-1">
							<?= substr($key->deskripsi,0,150); ?>
						</div>
					</div>
				</article>
				<br class="clearfix" />
			<?php } ?>
					
				<br class="clearfix" />				
					<div class="row text-center mt-1">
						<div class="col">
							<a class="btn btn-outline custom-border-width btn-primary custom-border-radius font-weight-semibold text-uppercase" href="<?= base_url('artikel-222') ?>">Tampilkan Semua Berita</a>
					</div>
				</div>
			</div>
			
		</div>
	</div>
	<section class="section-secondary custom-section-padding">
		<div class="container">
			<div class="row">
				<div class="col">
					<h2 class="font-weight-bold text-color-dark">&nbsp; Link Terkait</h2>
				</div>
			</div>
			<div class="row">
				<div class="col">
					<div class="owl-carousel show-nav-title custom-dots-style-1 custom-dots-position custom-xs-arrows-style-2 mb-0"
					data-plugin-options="{'autoplay':true,'autoplayTimeout':3000,'items': 8, 'margin': 20, 'autoHeight': true, 'loop': true, 'nav': false, 'dots': false}">
						<div><div class="team-item p-0">
							<a href="#" class="text-decoration-none">
							<span class="image-wrapper"><img src="<?= base_url('assets'); ?>/assets/images/banner/pt_pos.jpg" alt="" class="img-fluid" /></span></a>
						</div></div>
						<div><div class="team-item p-0">
							<a href="#" class="text-decoration-none">
							<span class="image-wrapper"><img src="<?= base_url('assets'); ?>/assets/images/banner/bpjs.jpg" alt="" class="img-fluid" /></span></a>
						</div></div>
						<div><div class="team-item p-0">
							<a href="#" class="text-decoration-none">
							<span class="image-wrapper"><img src="<?= base_url('assets'); ?>/assets/images/banner/polri.jpg" alt="" class="img-fluid" /></span></a>
						</div></div>
						<div><div class="team-item p-0">
							<a href="#" class="text-decoration-none">
							<span class="image-wrapper"><img src="<?= base_url('assets'); ?>/assets/images/banner/kejaksaan.jpg" alt="" class="img-fluid" /></span></a>
						</div></div>
						<div><div class="team-item p-0">
							<a href="#" class="text-decoration-none">
							<span class="image-wrapper"><img src="<?= base_url('assets'); ?>/assets/images/banner/kpk.jpg" alt="" class="img-fluid" /></span></a>
						</div></div>
						<div><div class="team-item p-0">
							<a href="#" class="text-decoration-none">
							<span class="image-wrapper"><img src="<?= base_url('assets'); ?>/assets/images/banner/bi.jpg" alt="" class="img-fluid" /></span></a>
						</div></div>
						<div><div class="team-item p-0">
							<a href="#" class="text-decoration-none">
							<span class="image-wrapper"><img src="<?= base_url('assets'); ?>/assets/images/banner/bpkp.jpg" alt="" class="img-fluid" /></span></a>
						</div></div>
						<div><div class="team-item p-0">
							<a href="#" class="text-decoration-none">
							<span class="image-wrapper"><img src="<?= base_url('assets'); ?>/assets/images/banner/bkpm.jpg" alt="" class="img-fluid" /></span></a>
						</div></div>
						<div><div class="team-item p-0">
							<a href="#" class="text-decoration-none">
							<span class="image-wrapper"><img src="<?= base_url('assets'); ?>/assets/images/banner/bappenas.jpg" alt="" class="img-fluid" /></span></a>
						</div></div>
						<div><div class="team-item p-0">
							<a href="https://bssn.go.id/" class="text-decoration-none">
							<span class="image-wrapper"><img src="<?= base_url('assets'); ?>/assets/images/banner/bsre.png" alt="" class="img-fluid" /></span></a>
						</div></div>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>


</div>