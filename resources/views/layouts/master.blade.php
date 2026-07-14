<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Shopora — shop electronics, clothing, and foods in one place.">

	<!-- title -->
	<title>{{ isset($title) ? $title.' | Shopora' : 'Shopora' }}</title>

	<!-- favicon -->
	<link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
	<!-- google font -->
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
	<!-- fontawesome -->
	<link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
	<!-- bootstrap -->
	<link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
	<!-- owl carousel -->
	<link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}">
	<!-- magnific popup -->
	<link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
	<!-- animate css -->
	<link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
	<!-- mean menu css -->
	<link rel="stylesheet" href="{{ asset('assets/css/meanmenu.min.css') }}">
	<!-- main style -->
	<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
	<!-- responsive -->
	<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
	<style>
		button.cart-btn {
			background-color: #F28123;
			color: #fff;
			border: none;
			padding: 10px 20px;
			display: inline-block;
			border-radius: 50px;
			font-weight: 600;
			cursor: pointer;
		}
		button.cart-btn:hover {
			background-color: #051922;
			color: #F28123;
		}
		.shopping-cart {
			position: relative;
		}
		.cart-count {
			position: absolute;
			top: -8px;
			right: -10px;
			background: #F28123;
			color: #fff;
			border-radius: 50%;
			font-size: 11px;
			min-width: 18px;
			height: 18px;
			line-height: 18px;
			text-align: center;
			padding: 0 4px;
		}
	</style>
</head>
<body>
	
	<!--PreLoader-->
    <div class="loader">
        <div class="loader-inner">
            <div class="circle"></div>
        </div>
    </div>
    <!--PreLoader Ends-->
	
	<!-- header -->
	<div class="top-header-area" id="sticker">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-sm-12 text-center">
					<div class="main-menu-wrap">
						<!-- logo -->
						<div class="site-logo">
							<a href="{{ url('/') }}" class="brand-logo">
								<span class="brand-name">Shopora</span>
							</a>
						</div>
						<!-- logo -->

						<!-- menu start -->
						<nav class="main-menu">
							<ul>
								<li class="current-list-item"><a href="{{ url('/') }}">Home</a></li>
								<li><a href="{{ route('products.index') }}">Products</a></li>
								<li><a href="{{ route('categories.index') }}">Categories</a></li>
								@auth
									@if (auth()->user()->isClient())
										<li><a href="{{ route('orders.index') }}">Orders</a></li>
										<li><a href="{{ route('profile.show') }}">Profile</a></li>
									@elseif (auth()->user()->isAdmin())
										<li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
									@elseif (auth()->user()->isSuperAdmin())
										<li><a href="{{ route('super-admin.admins.index') }}">Admins</a></li>
									@endif
									<li>
										<form method="POST" action="{{ route('logout') }}" class="d-inline">
											@csrf
											<button type="submit" class="btn btn-link p-0" style="color: inherit; text-decoration: none;">Logout</button>
										</form>
									</li>
								@else
									<li><a href="{{ route('login') }}">Login</a></li>
									<li><a href="{{ route('register') }}">Register</a></li>
								@endauth
								<li>
									<div class="header-icons">
										@auth
											@if (auth()->user()->isClient())
												<a class="shopping-cart" href="{{ route('cart.index') }}">
													<i class="fas fa-shopping-cart"></i>
													@if (($cartCount ?? 0) > 0)
														<span class="cart-count">{{ $cartCount }}</span>
													@endif
												</a>
											@endif
										@else
											<a class="shopping-cart" href="{{ route('login') }}" title="Login to view cart">
												<i class="fas fa-shopping-cart"></i>
											</a>
										@endauth
										<a class="mobile-hide search-bar-icon" href="#"><i class="fas fa-search"></i></a>
									</div>
								</li>
							</ul>
						</nav>
						<a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
						<div class="mobile-menu"></div>
						<!-- menu end -->
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end header -->
	
	<!-- search area -->
	<div class="search-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<span class="close-btn"><i class="fas fa-window-close"></i></span>
					<div class="search-bar">
						<div class="search-bar-tablecell">
							<h3>Search For:</h3>
							<form method="GET" action="{{ route('products.index') }}">
								<input type="text" name="q" placeholder="Keywords" value="{{ request('q') }}" required>
								<button type="submit">Search <i class="fas fa-search"></i></button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end search area -->

	<!-- home page slider -->
	<div class="homepage-slider">
		<!-- electronics -->
		<div class="single-homepage-slider homepage-bg-1">
			<div class="container">
				<div class="row">
					<div class="col-md-12 col-lg-7 offset-lg-1 offset-xl-0">
						<div class="hero-text">
							<div class="hero-text-tablecell">
								<p class="subtitle">Electric Devices</p>
								<h1>Tech & Gadgets for Everyday Life</h1>
								<div class="hero-btns">
									<a href="{{ route('products.index') }}" class="boxed-btn">Shop Electronics</a>
									<a href="{{ route('categories.index') }}" class="bordered-btn">Browse Categories</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- clothing -->
		<div class="single-homepage-slider homepage-bg-2">
			<div class="container">
				<div class="row">
					<div class="col-lg-10 offset-lg-1 text-center">
						<div class="hero-text">
							<div class="hero-text-tablecell">
								<p class="subtitle">Fashion</p>
								<h1>Clothes for Men & Women</h1>
								<div class="hero-btns">
									<a href="{{ route('products.index') }}" class="boxed-btn">Shop Clothing</a>
									<a href="{{ route('categories.index') }}" class="bordered-btn">View Categories</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- foods -->
		<div class="single-homepage-slider homepage-bg-3">
			<div class="container">
				<div class="row">
					<div class="col-lg-10 offset-lg-1 text-right">
						<div class="hero-text">
							<div class="hero-text-tablecell">
								<p class="subtitle">Fresh & Packaged</p>
								<h1>Foods for Your Daily Needs</h1>
								<div class="hero-btns">
									<a href="{{ route('products.index') }}" class="boxed-btn">Shop Foods</a>
									<a href="{{ route('categories.index') }}" class="bordered-btn">Explore More</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>


@yield('content')


  <!-- footer -->
	<div class="footer-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6">
					<div class="footer-box about-widget">
						<h2 class="widget-title">About us</h2>
						<p>Shopora brings electronics, clothing, and foods together in one simple store for everyday shopping.</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box get-in-touch">
						<h2 class="widget-title">Get in Touch</h2>
						<ul>
							<li>34/8, East Hukupara, Gifirtok, Sadan.</li>
							<li>support@shopora.com</li>
							<li>+00 111 222 3333</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box pages">
						<h2 class="widget-title">Pages</h2>
						<ul>
							<li><a href="{{ url('/') }}">Home</a></li>
							<li><a href="{{ route('products.index') }}">Products</a></li>
							<li><a href="{{ route('categories.index') }}">Categories</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box subscribe">
						<h2 class="widget-title">Subscribe</h2>
						<p>Subscribe to our mailing list to get the latest updates.</p>
						<form action="index.html">
							<input type="email" placeholder="Email">
							<button type="submit"><i class="fas fa-paper-plane"></i></button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end footer -->
	
	<!-- copyright -->
	<div class="copyright">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-12">
					<p>Copyrights &copy; 2019 - <a href="https://imransdesign.com/">Imran Hossain</a>,  All Rights Reserved.<br>
						Distributed By - <a href="https://themewagon.com/">Themewagon</a>
					</p>
				</div>
				<div class="col-lg-6 text-right col-md-12">
					<div class="social-icons">
						<ul>
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-linkedin"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-dribbble"></i></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end copyright -->
	
	<!-- jquery -->
	<script src="{{ asset('assets/js/jquery-1.11.3.min.js') }}"></script>
	<!-- bootstrap -->
	<script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
	<!-- count down -->
	<script src="{{ asset('assets/js/jquery.countdown.js') }}"></script>
	<!-- isotope -->
	<script src="{{ asset('assets/js/jquery.isotope-3.0.6.min.js') }}"></script>
	<!-- waypoints -->
	<script src="{{ asset('assets/js/waypoints.js') }}"></script>
	<!-- owl carousel -->
	<script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
	<!-- magnific popup -->
	<script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
	<!-- mean menu -->
	<script src="{{ asset('assets/js/jquery.meanmenu.min.js') }}"></script>
	<!-- sticker js -->
	<script src="{{ asset('assets/js/sticker.js') }}"></script>
	<!-- main js -->
	<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>