@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2">
				<div class="section-title text-center">
					<h3><span class="orange-text">My</span> Profile</h3>
				</div>
				<div class="single-product-content">
					<p><strong>Name:</strong> {{ $user->name }}</p>
					<p><strong>Email:</strong> {{ $user->email }}</p>
					<p><strong>Role:</strong> {{ $user->role->label() }}</p>
					<p class="mt-4">
						<form method="POST" action="{{ route('logout') }}" class="d-inline">
							@csrf
							<button type="submit" class="boxed-btn">Logout</button>
						</form>
					</p>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
