@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">
					<h3><span class="orange-text">{{ $category->name }}</span> Products</h3>
					<p>{{ $category->description }}</p>
				</div>
			</div>
		</div>

		<div class="row">
			@forelse ($products as $product)
			<div class="col-lg-4 col-md-6 text-center">
				<div class="single-product-item">
					<div class="product-image">
						<a href="{{ route('products.show', $product) }}">
							<img src="{{ asset($product->imgpath) }}" alt="{{ $product->name }}">
						</a>
					</div>
					<h3>
						<a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
					</h3>
					<p class="product-price">${{ number_format($product->price, 2) }}</p>
					<p>{{ $product->description }}</p>
					<a href="{{ route('products.show', $product) }}" class="cart-btn">View details</a>
					@auth
						@if (auth()->user()->isClient() && $product->quantity > 0)
							<form method="POST" action="{{ route('cart.store', $product) }}" class="d-inline mt-2">
								@csrf
								<input type="hidden" name="quantity" value="1">
								<button type="submit" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
							</form>
						@endif
					@endauth
				</div>
			</div>
			@empty
			<div class="col-12 text-center">
				<p>No products found in this category.</p>
				<a href="{{ route('categories.index') }}" class="boxed-btn">Back to Categories</a>
			</div>
			@endforelse
		</div>
	</div>
</div>
@endsection
