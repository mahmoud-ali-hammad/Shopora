@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">
					<h3>
						@if ($search !== '')
							<span class="orange-text">Search</span> Results
						@else
							<span class="orange-text">All</span> Products
						@endif
					</h3>
					<p>
						@if ($search !== '')
							Showing results for "{{ $search }}" ({{ $products->count() }} found).
						@else
							Browse products from shoporaDb.
						@endif
					</p>
				</div>
			</div>
		</div>

		<div class="row mb-4">
			<div class="col-lg-10 offset-lg-1">
				<form method="GET" action="{{ route('products.index') }}" class="row align-items-end">
					<div class="col-md-4 mb-2">
						<label for="q">Search</label>
						<input id="q" type="text" name="q" class="form-control" value="{{ $search }}" placeholder="Product name or description">
					</div>
					<div class="col-md-3 mb-2">
						<label for="category">Category</label>
						<select id="category" name="category" class="form-control">
							<option value="">All categories</option>
							@foreach ($categories as $category)
								<option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>
									{{ $category->name }}
								</option>
							@endforeach
						</select>
					</div>
					<div class="col-md-3 mb-2">
						<label for="sort">Sort by</label>
						<select id="sort" name="sort" class="form-control">
							<option value="latest" @selected($sort === 'latest')>Newest</option>
							<option value="name" @selected($sort === 'name')>Name</option>
							<option value="price_asc" @selected($sort === 'price_asc')>Price: low to high</option>
							<option value="price_desc" @selected($sort === 'price_desc')>Price: high to low</option>
						</select>
					</div>
					<div class="col-md-2 mb-2">
						<button type="submit" class="boxed-btn w-100">Filter</button>
					</div>
				</form>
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
					<p class="product-price"><span>{{ $product->category->name ?? '' }}</span> ${{ number_format($product->price, 2) }}</p>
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
				<p>No products found{{ $search !== '' ? ' for your search' : '' }}.</p>
				<a href="{{ route('products.index') }}" class="boxed-btn">Clear filters</a>
			</div>
			@endforelse
		</div>
	</div>
</div>
@endsection
