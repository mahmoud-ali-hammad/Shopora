@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 offset-lg-3">
				<div class="section-title text-center">
					<h3><span class="orange-text">Edit</span> Profile</h3>
					<p>Update your name, email, or password.</p>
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

				<form method="POST" action="{{ route('profile.update') }}" class="contact-form">
					@csrf
					@method('PUT')
					<p>
						<input type="text" name="name" placeholder="Full name" value="{{ old('name', $user->name) }}" required>
					</p>
					<p>
						<input type="email" name="email" placeholder="Email" value="{{ old('email', $user->email) }}" required>
					</p>
					<p>
						<input type="password" name="current_password" placeholder="Current password (required to change password)">
					</p>
					<p>
						<input type="password" name="password" placeholder="New password (optional)">
					</p>
					<p>
						<input type="password" name="password_confirmation" placeholder="Confirm new password">
					</p>
					<p class="text-center">
						<button type="submit" class="boxed-btn">Save Changes</button>
						<a href="{{ route('profile.show') }}" class="bordered-btn">Cancel</a>
					</p>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection
