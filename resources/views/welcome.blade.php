
@extends('layouts.master')	

@section('content')

<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">	
					<h3><span class="orange-text">Our</span> categories</h3>
					<p>Shop electronics, clothing, and foods — all in one place.</p>
				</div>
			</div>
		</div>

		<div class="row">
		@foreach ($categories as $category)
		<div class="col-lg-4 col-md-6 text-center">
			<div class="single-product-item">
				<div class="product-image">
					<a href="{{ route('category.form') }}"><img src="{{ asset($category->imgpath) }}" alt="{{ $category->name }}"></a>
				</div>
				<h3>{{ $category->name }}</h3>
				<p>{{ $category->description }}</p>
			</div>
		</div>
		@endforeach
		</div>
	</div>
</div>
<!-- end product section -->
@endsection