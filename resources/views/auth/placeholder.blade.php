@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">
					<h3>{{ $heading }}</h3>
					<p>{{ $message }}</p>
				</div>
				<form method="POST" action="{{ route('logout') }}">
					@csrf
					<button type="submit" class="boxed-btn">Logout</button>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection
