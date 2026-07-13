@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 offset-lg-3">
				<div class="section-title text-center">
					<h3><span class="orange-text">Sign</span> In</h3>
					<p>Access your Shopora account.</p>
				</div>

				@if ($errors->any())
					<div class="alert alert-danger">
						<ul class="mb-0">
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif

				<form method="POST" action="{{ route('login') }}" class="contact-form">
					@csrf
					<p>
						<input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus>
					</p>
					<p>
						<input type="password" name="password" placeholder="Password" required>
					</p>
					<p class="text-left">
						<label>
							<input type="checkbox" name="remember" value="1" @checked(old('remember'))>
							Remember me
						</label>
					</p>
					<p class="text-center">
						<button type="submit" class="boxed-btn">Login</button>
					</p>
					<p class="text-center mt-3">
						Don&apos;t have an account?
						<a href="{{ route('register') }}">Register as client</a>
					</p>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection
