<!DOCTYPE html>
<html lang="en" class="js touch history boxshadow csstransforms3d csstransitions video svg webkit chrome win js touch sticky-header-enabled">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
	<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
	<meta charset="utf-8" />
	<meta name="description" content="Dinas Lingkungan Hidup dan Kebersihan, Kabupaten Sidoarjo">
	<meta name="keywords" content="DLHK, Dinas Lingkungan Hidup dan Kebersihan, Kabupaten Sidoarjo">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-touch-fullscreen" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="default">
	<meta name="mobile-web-app-capable" content="yes">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="msapplication-tap-highlight" content="no">
	<meta name="msapplication-TileColor" content="#00bcd4">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover,, shrink-to-fit=no" />

	<link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets'); ?>/assets/images/icon/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets'); ?>/assets/images/icon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets'); ?>/assets/images/icon/favicon-16x16.png">
	<link rel="apple-touch-icon" sizes="192x192" href="<?= base_url('assets'); ?>/assets/images/icon/android-chrome-192x192.png">
	<link rel="apple-touch-icon" sizes="512x512" href="<?= base_url('assets'); ?>/assets/images/icon/android-chrome-512x512.png">
	<link rel="shortcut icon" href="<?= base_url('assets'); ?>/assets/images/icon/favicon.ico" type="image/x-icon" />
	<link rel="canonical" href="http://dpmptsp.magetan.go.idhttps://dpmptsp.magetan.go.id/portal/" />
	<link rel='dns-prefetch' href='../index.html' />
	<link rel="alternate" type="application/rss+xml" title="Site" />
	<title>DLHK KABUPATEN SIDOARJO</title>
	<link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,700%7CSintony:400,700" rel="stylesheet" type="text/css" />
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
	<link href="<?= base_url('assets'); ?>/assets/css/bootstrap.min.css" type="text/css" rel="stylesheet" />
	<link href="<?= base_url('assets'); ?>/assets/css/fontawesome-all.min.css" type="text/css" rel="stylesheet" />
	<link rel="stylesheet" href="<?= base_url('assets'); ?>/assets/css/animate.min.css" />
	<link rel="stylesheet" href="<?= base_url('assets'); ?>/assets/css/simple-line-icons.min.css" />
	<link rel="stylesheet" href="<?= base_url('assets'); ?>/assets/css/owl.carousel.min.css" />
	<link rel="stylesheet" href="<?= base_url('assets'); ?>/assets/css/owl.theme.default.min.css" />
	<link rel="stylesheet" href="<?= base_url('assets'); ?>/assets/css/magnific-popup.min.css" />
	<!-- Theme CSS -->
	<link rel="stylesheet" href="<?= base_url('assets'); ?>/assets/css/theme.css" />
	<!-- Current Page CSS -->
	<link rel="stylesheet" href="<?= base_url('assets'); ?>/assets/css/settings.css" />
	<link rel="stylesheet" href="<?= base_url('assets'); ?>/assets/css/layers.css" />
	<link rel="stylesheet" href="<?= base_url('assets'); ?>/assets/css/navigation.css" />
	<!-- Head Libs -->
	<script src="<?= base_url('assets'); ?>/assets/js/style.switcher.localstorage.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/modernizr.min.js"></script>
	<link href="<?= base_url('assets'); ?>/assets/css/site_custom.css" type="text/css" rel="stylesheet" />


	<style>
		body {
			font-family: Arial, Helvetica, sans-serif;
		}

		#myImg {
			border-radius: 5px;
			cursor: pointer;
			transition: 0.3s;
		}

		#myImg:hover {
			opacity: 0.7;
		}

		/* The Modal (background) */
		.modal {
			display: none;
			/* Hidden by default */
			position: fixed;
			/* Stay in place */
			z-index: 1;
			/* Sit on top */
			padding-top: 100px;
			/* Location of the box */
			left: 0;
			top: 0;
			width: 100%;
			/* Full width */
			height: 100%;
			/* Full height */
			overflow: auto;
			/* Enable scroll if needed */
			background-color: rgb(0, 0, 0);
			/* Fallback color */
			background-color: rgba(0, 0, 0, 0.9);
			/* Black w/ opacity */
			margin-top: 75px;
		}

		/* Modal Content (image) */
		.modal-content {
			margin: auto;
			display: block;
			min-width: 600px;
		}

		.modal-backdrop {
			z-index: -1;
		}

		/* Caption of Modal Image */
		#caption {
			margin: auto;
			display: block;
			width: 80%;
			max-width: 700px;
			text-align: center;
			color: #ccc;
			padding: 10px 0;
			height: 150px;
		}

		/* Add Animation */
		.modal-content,
		#caption {
			-webkit-animation-name: zoom;
			-webkit-animation-duration: 0.6s;
			animation-name: zoom;
			animation-duration: 0.6s;
		}

		@-webkit-keyframes zoom {
			from {
				-webkit-transform: scale(0)
			}

			to {
				-webkit-transform: scale(1)
			}
		}

		@keyframes zoom {
			from {
				transform: scale(0)
			}

			to {
				transform: scale(1)
			}
		}

		/* The Close Button */
		.close {
			position: absolute;
			top: 15px;
			right: 35px;
			color: #f1f1f1;
			font-size: 40px;
			font-weight: bold;
			transition: 0.3s;
		}

		.close:hover,
		.close:focus {
			color: #bbb;
			text-decoration: none;
			cursor: pointer;
		}

		/* 100% Image Width on Smaller Screens */
		@media only screen and (max-width: 700px) {
			.modal-content {
				width: 100%;
			}
		}
	</style>
</head>

<body id="site" class="">
	<div class="body">
		<!-- <header id="header" class="header-narrow header-semi-transparent header-transparent-sticky-deactive custom-header-transparent-bottom-border" data-plugin-options="{'stickyEnabled': true, 'stickyEnableOnBoxed': true, 'stickyEnableOnMobile': true, 'stickyStartAt': 1, 'stickySetTop': '1'}"> -->
		<header id="header" class="header-narrow custom-header-transparent-bottom-border" data-plugin-options="{'stickyEnabled': true, 'stickyEnableOnBoxed': true, 'stickyEnableOnMobile': true, 'stickyStartAt': 1, 'stickySetTop': '1'}">
			<div class="header-body">
				<div class="header-container container">
					<div class="header-row">
						<div class="header-column">
							<div class="header-row">
								<div class="header-logo">
									<a href="<?= base_url(); ?>">
										<img alt="" src="<?= base_url('assets'); ?>/assets/images/logo-slim.png" height="50px" />
									</a>
								</div>
							</div>
						</div>
						<div class="header-column justify-content-end">
							<div class="header-row">
								<div class="header-nav header-nav-dark-dropdown">
									<div class="header-nav-main header-nav-main-square custom-header-nav-main-effect-1">
										<nav class="collapse">
											<ul class="nav nav-pills" id="mainNav">

												<li><a class="nav-link active" href="<?= base_url(); ?>">HOME</a></li>
												<?php foreach ($menu as $key) {
													if ($key->jenis == "dropdown") { ?>

														<li class="dropdown dropdown-primary"><a class="dropdown-toggle nav-link" href="#"><?= $key->title ?></a>
															<ul class="dropdown-menu">
																<?php foreach ($sub_menu as $sub) {
																	if ($key->sub_id == $sub->id_menu_sub) { ?>
																		<li><a class="dropdown-item" href="<?= base_url("artikel-$sub->id") ?>1"><?= $sub->nama ?></a></li>
																<?php }
																} ?>
															</ul>
														</li>
													<?php } elseif ($key->jenis == "menu") { ?>
														<li><a class="nav-link" href="<?= base_url("artikel-$key->sub_id") ?>2"><?= $key->title ?></a></li>
												<?php }
												}
												?>
												<li><a class="nav-link" href="<?= base_url("home") ?>">ADMIN</a></li>
											</ul>
										</nav>
									</div>
									<button class="btn header-btn-collapse-nav" data-toggle="collapse" data-target=".header-nav-main nav">
										<i class="fas fa-bars"></i>
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</header>

		<?php $this->load->view($content); ?>


		<div id="mppModal" class="modal">
			<!-- <span class="close" id="tutup">&times;</span> !-->
			<img class="modal-content" id="img02" src="<?= base_url('assets'); ?>/assets/imgmodal/mpp_20200321_01.jpg">
			<img class="modal-content" id="img03" src="<?= base_url('assets'); ?>/assets/imgmodal/mpp_20200321_02.jpg">
			<div id="caption"></div>
		</div>

		<script type="text/javascript" src="<?= base_url('assets'); ?>/assets/code.jquery.com/jquery-3.2.1.min.js"></script>

		<script type="text/javascript">
			$(window).on('load', function() {
				$('#').modal('show');
			});
		</script>
		<!-- The Modal -->

		<div id="klikModal" class="modal">
			<!-- <span class="close" id="tutup">&times;</span> !-->
			<img class="modal-content" id="img02" src="<?= base_url('assets'); ?>/assets/imgmodal/mpp_20200321_01.jpg">
			<img class="modal-content" id="img03" src="<?= base_url('assets'); ?>/assets/imgmodal/mpp_20200321_02.jpg">
			<div id="caption"></div>
		</div>

		<div id="myModal" class="modal">
			<span class="close" id="tutup">&times;</span>
			<img class="modal-content" id="img01">
			<div id="caption"></div>
		</div>

		<section class="section section-text-light section-background m-0" style="background: url('<?= base_url('assets'); ?>/assets/images/footer-construction.jpg'); background-size: cover;">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 custom-sm-margin-top">
						<div class="row">
							<div class="col-md-4">
								<img src="<?= base_url() ?>/assets/assets/images/IMAGE-BANNER-1542185407.png" height="75px">
								<ul class="list list-icons list-icons-sm font-weight-bold" style="color: white; text-align: justify;">
									Sidoarjo dulu dikenal sebagai pusat Kerajaan Janggala. Pada masa kolonialisme Hindia Belanda, daerah Sidoarjo bernama Sidokare, yang merupakan bagian dari Kabupaten Surabaya.
								</ul>
							</div>

							<div class="col-md-4" style="padding-left: 100px;">
								<h5>Telepon Penting</h5>
								<ul class="list list-icons list-icons-sm font-weight-bold">
									<li><i class="fa fa-caret-right"></i> <a class="white-text">Darurat : 112</a></li>
									<li><i class="fa fa-caret-right"></i> <a class="white-text">Polisi : 110</a></li>
									<li><i class="fa fa-caret-right"></i> <a class="white-text">Damkar : 123</a></li>
									<li><i class="fa fa-caret-right"></i> <a class="white-text">Ambulan : 118</a></li>
									<li><i class="fa fa-caret-right"></i> <a class="white-text">Tim SAR : 122</a></li>
								</ul>
							</div>
							<div class="col-md-4">
								<h5 class="font-weight-bold">&nbsp; Hubungi Kami</h5>
								<!-- <p class="custom-opacity-font"></p> -->
								<div class="row">
									<div class="col-lg-12">
										<h4 class="mb-1 text-4">Alamat</h4>
										<p class="mb-0">Jl. Raya Siwalan Panji No. 36 , Buduran, <br />Kabupaten Sidoarjo, <br> Jawa Timur</p>
									</div>
									<div class="col-lg-12">
										<h4 class="mb-1 text-4">Telepon</h4>
										<a href="tel:+623215885551" class="text-decoration-none" target="_blank" title="Call Us">
											<span class="custom-call-to-action-2 text-color-light text-2 custom-opacity-font">
												<span class="info text-3">
													(031) 8963184, 8946551
												</span>
											</span>
										</a>
									</div>
									<div class="col-lg-12">
										<h4 class="mb-1 text-4">Email</h4>
										<a class="text-decoration-none" target="_blank" title="Mail Us">
											<span class="custom-call-to-action-2 text-color-light text-2 custom-opacity-font">
												<span class="info text-3">
													dlhk.sidoarjokab@gmail.com,<br> dlhk@sidoarjokab.go.id
												</span>
											</span>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<footer id="footer">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 text-center">
						<p>2020 © - <?= date('Y'); ?> © <span class="text-color-light"> DLHK Kabupaten Sidoarjo</span></p>
					</div>
				</div>
			</div>
		</footer>
	</div>



	<script type="text/javascript" src="<?= base_url('assets'); ?>/code.jquery.com/jquery-3.2.1.min.js"></script>




	<script type="text/javascript" src="<?= base_url('assets'); ?>/assets/js/bin/materialize.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/jquery.appear.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/jquery.easing.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/jquery-cookie.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/popper.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/bootstrap.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/common.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/jquery.validation.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/jquery.easy-pie-chart.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/jquery.gmap.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/jquery.lazyload.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/jquery.isotope.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/owl.carousel.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/jquery.magnific-popup.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/vide.min.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/theme.js"></script>
	<script type="text/javascript" src="<?= base_url('assets'); ?>/assets/js/jquery.themepunch.tools.min.js"></script>
	<script type="text/javascript" src="<?= base_url('assets'); ?>/assets/js/jquery.themepunch.revolution.min.js"></script>
	<script type="text/javascript" src="<?= base_url('assets'); ?>/assets/js/js_custom.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/view.contact.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/demo-business-consulting.js"></script>
	<script src="<?= base_url('assets'); ?>/assets/js/theme.init.js"></script>



	<script>
		// Get the modal
		var modal = document.getElementById('myModal');

		// Get the image and insert it inside the modal - use its "alt" text as a caption
		var img1 = document.getElementById('myImg1');
		var img2 = document.getElementById('myImg2');
		var img3 = document.getElementById('myImg3');

		var modalImg = document.getElementById("img01");
		var captionText = document.getElementById("caption");

		img1.onclick = function() {
			modal.style.display = "block";
			modalImg.src = this.src;
			captionText.innerHTML = this.alt;
		}
		img2.onclick = function() {
			modal.style.display = "block";
			modalImg.src = this.src;
			captionText.innerHTML = this.alt;
		}
		img3.onclick = function() {
			modal.style.display = "block";
			modalImg.src = this.src;
			captionText.innerHTML = this.alt;
		}

		// Get the <span> element that closes the modal
		var span = document.getElementsByClassName("close")[0];

		// When the user clicks on <span> (x), close the modal
		span.onclick = function() {
			modal.style.display = "none";
		}
	</script>




</body>

<!-- Mirrored from dpmptsp.magetan.go.id/portal/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 17 Jun 2022 01:19:47 GMT -->

</html>