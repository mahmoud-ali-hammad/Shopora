@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">
					<h3><span class="orange-text">All</span> Products</h3>
					<p>Browse products from shoporaDb.</p>
				</div>
			</div>
		</div>

		<div class="row">
			@forelse ($products as $product)
			<div class="col-lg-4 col-md-6 text-center">
				<div class="single-product-item">
					<div class="product-image">
						<img src="{{ asset($product->imgpath) }}" alt="{{ $product->name }}">
					</div>
					<h3>{{ $product->name }}</h3>
					<p class="product-price"><span>{{ $product->category->name ?? '' }}</span> ${{ number_format($product->price, 2) }}</p>
					<p>{{ $product->description }}</p>
				</div>
			</div>
			@empty
			<div class="col-12 text-center">
				<p>No products found.</p>
			</div>
			@endforelse
		</div>
	</div>
</div>
@endsection
