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
					<div class="single-product-form">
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
