@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-md-5">
				<div class="single-product-img">
					<img src="{{ asset($product->imgpath) }}" alt="{{ $product->name }}">
				</div>
			</div>
			<div class="col-md-7">
				<div class="single-product-content">
					<h3>{{ $product->name }}</h3>
					<p class="single-product-pricing">
						@if ($product->category)
							<span>
								<a href="{{ route('categories.show', $product->category) }}">
									{{ $product->category->name }}
								</a>
							</span>
						@endif
						${{ number_format($product->price, 2) }}
					</p>
					<p>{{ $product->description }}</p>
					<p>
						@if ($product->quantity > 0)
							In stock: {{ $product->quantity }}
						@else
							Out of stock
						@endif
					</p>

					@if (session('success'))
						<div class="alert alert-success">{{ session('success') }}</div>
					@endif
					@if (session('error'))
						<div class="alert alert-danger">{{ session('error') }}</div>
					@endif

					<div class="single-product-form">
						@auth
							@if (auth()->user()->isClient() && $product->quantity > 0)
								<form method="POST" action="{{ route('cart.store', $product) }}" class="d-inline-flex align-items-center flex-wrap" style="gap: 10px;">
									@csrf
									<input type="number" name="quantity" min="1" max="{{ $product->quantity }}" value="1" style="width: 80px;">
									<button type="submit" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
								</form>
							@elseif (auth()->user()->isClient())
								<span class="text-muted">Out of stock</span>
							@endif
						@else
							@if ($product->quantity > 0)
								<a href="{{ route('login') }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Login to Add to Cart</a>
							@endif
						@endauth
						<a href="{{ route('products.index') }}" class="boxed-btn">Back to Products</a>
						@if ($product->category)
							<a href="{{ route('categories.show', $product->category) }}" class="boxed-btn">
								More in {{ $product->category->name }}
							</a>
						@endif
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
