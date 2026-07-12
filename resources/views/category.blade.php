@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">
					<h3><span class="orange-text">All</span> Categories</h3>
					<p>Electronics, clothing, and foods available in shoporaDb.</p>
				</div>
			</div>
		</div>

		<div class="row">
			@forelse ($categories as $category)
			<div class="col-lg-4 col-md-6 text-center">
				<div class="single-product-item">
					<div class="product-image">
						<img src="{{ asset($category->imgpath) }}" alt="{{ $category->name }}">
					</div>
					<h3>{{ $category->name }}</h3>
					<p>{{ $category->description }}</p>
				</div>
			</div>
			@empty
			<div class="col-12 text-center">
				<p>No categories found.</p>
			</div>
			@endforelse
		</div>
	</div>
</div>
@endsection
