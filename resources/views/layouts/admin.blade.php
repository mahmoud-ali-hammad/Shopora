<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>{{ isset($title) ? $title.' | Shopora Admin' : 'Shopora Admin' }}</title>
	<link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
	<style>
		:root {
			--panel-bg: #1b1f2a;
			--panel-accent: #f28123;
			--panel-surface: #ffffff;
			--panel-muted: #6c757d;
		}
		body {
			background: linear-gradient(160deg, #f7f4ef 0%, #eef2f7 100%);
			min-height: 100vh;
			font-family: "Poppins", "Open Sans", sans-serif;
		}
		.admin-shell {
			display: grid;
			grid-template-columns: 240px 1fr;
			min-height: 100vh;
		}
		.admin-sidebar {
			background: var(--panel-bg);
			color: #fff;
			padding: 1.5rem 1rem;
		}
		.admin-sidebar .brand {
			font-size: 1.4rem;
			font-weight: 700;
			margin-bottom: 2rem;
			display: block;
			color: #fff;
			text-decoration: none;
		}
		.admin-sidebar .brand span { color: var(--panel-accent); }
		.admin-sidebar a {
			display: block;
			color: rgba(255,255,255,.85);
			text-decoration: none;
			padding: .6rem .8rem;
			border-radius: .4rem;
			margin-bottom: .25rem;
		}
		.admin-sidebar a:hover,
		.admin-sidebar a.active {
			background: rgba(242,129,35,.2);
			color: #fff;
		}
		.admin-main { padding: 2rem; }
		.admin-card {
			background: var(--panel-surface);
			border-radius: .75rem;
			padding: 1.5rem;
			box-shadow: 0 10px 30px rgba(27,31,42,.06);
		}
		.stat-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
			gap: 1rem;
			margin-bottom: 1.5rem;
		}
		.stat-card {
			background: var(--panel-surface);
			border-radius: .75rem;
			padding: 1.25rem;
			box-shadow: 0 10px 30px rgba(27,31,42,.06);
		}
		.stat-card .label { color: var(--panel-muted); font-size: .9rem; }
		.stat-card .value { font-size: 1.8rem; font-weight: 700; color: var(--panel-bg); }
		.btn-accent {
			background: var(--panel-accent);
			border-color: var(--panel-accent);
			color: #fff;
		}
		.btn-accent:hover {
			background: #d96f18;
			border-color: #d96f18;
			color: #fff;
		}
		@media (max-width: 768px) {
			.admin-shell { grid-template-columns: 1fr; }
			.admin-sidebar { padding-bottom: .5rem; }
		}
	</style>
</head>
<body>
	<div class="admin-shell">
		<aside class="admin-sidebar">
			<a href="{{ url('/') }}" class="brand">Shop<span>ora</span></a>
			@yield('sidebar')
			<form method="POST" action="{{ route('logout') }}" class="mt-4">
				@csrf
				<button type="submit" class="btn btn-sm btn-outline-light w-100">Logout</button>
			</form>
		</aside>
		<main class="admin-main">
			@if (session('success'))
				<div class="alert alert-success">{{ session('success') }}</div>
			@endif
			@if (session('error'))
				<div class="alert alert-danger">{{ session('error') }}</div>
			@endif
			@if ($errors->any())
				<div class="alert alert-danger">
					<ul class="mb-0">
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif
			@yield('content')
		</main>
	</div>
	<script src="{{ asset('assets/js/jquery-1.11.3.min.js') }}"></script>
	<script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
</body>
</html>
