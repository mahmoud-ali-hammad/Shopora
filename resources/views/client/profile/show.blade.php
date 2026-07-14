@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2">
				<div class="section-title text-center">
					<h3><span class="orange-text">My</span> Profile</h3>
					<p>Manage your Shopora account details.</p>
				</div>

				@if (session('success'))
					<div class="alert alert-success text-center">{{ session('success') }}</div>
				@endif

				<div class="single-product-content">
					<p><strong>Name:</strong> {{ $user->name }}</p>
					<p><strong>Email:</strong> {{ $user->email }}</p>
					<p><strong>Member since:</strong> {{ $user->created_at->format('M d, Y') }}</p>
					<div class="single-product-form mt-4">
						<a href="{{ route('orders.index') }}" class="boxed-btn">My Orders</a>
						<a href="{{ route('profile.edit') }}" class="boxed-btn">Edit Profile</a>
						<form method="POST" action="{{ route('logout') }}" class="d-inline">
							@csrf
							<button type="submit" class="bordered-btn">Logout</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
