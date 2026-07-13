@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 offset-lg-3">
				<div class="section-title text-center">
					<h3><span class="orange-text">Create</span> Account</h3>
					<p>Register as a Shopora client.</p>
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

				<form method="POST" action="{{ route('register') }}" class="contact-form">
					@csrf
					<p>
						<input type="text" name="name" placeholder="Full name" value="{{ old('name') }}" required autofocus>
					</p>
					<p>
						<input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
					</p>
					<p>
						<input type="password" name="password" placeholder="Password" required>
					</p>
					<p>
						<input type="password" name="password_confirmation" placeholder="Confirm password" required>
					</p>
					<p class="text-center">
						<button type="submit" class="boxed-btn">Register</button>
					</p>
					<p class="text-center mt-3">
						Already have an account?
						<a href="{{ route('login') }}">Login</a>
					</p>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection
