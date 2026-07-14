@extends('layouts.master')

@section('content')
<div class="cart-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">
					<h3><span class="orange-text">Your</span> Cart</h3>
					<p>Review items before you continue shopping.</p>
				</div>
			</div>
		</div>

		@if (session('success'))
			<div class="alert alert-success text-center">{{ session('success') }}</div>
		@endif
		@if (session('error'))
			<div class="alert alert-danger text-center">{{ session('error') }}</div>
		@endif
		@if ($errors->any())
			<div class="alert alert-danger">
				<ul class="mb-0">
					@foreach ($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
		@endif

		@if ($items->isEmpty())
			<div class="row">
				<div class="col-12 text-center">
					<p>Your cart is empty.</p>
					<a href="{{ route('products.index') }}" class="boxed-btn">Browse Products</a>
				</div>
			</div>
		@else
			<div class="row">
				<div class="col-lg-8 col-md-12">
					<div class="cart-table-wrap">
						<table class="cart-table">
							<thead class="cart-table-head">
								<tr class="table-head-row">
									<th class="product-remove"></th>
									<th class="product-image">Image</th>
									<th class="product-name">Name</th>
									<th class="product-price">Price</th>
									<th class="product-quantity">Quantity</th>
									<th class="product-total">Total</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($items as $item)
									<tr class="table-body-row">
										<td class="product-remove">
											<form method="POST" action="{{ route('cart.destroy', $item->product) }}">
												@csrf
												@method('DELETE')
												<button type="submit" class="btn btn-link p-0" title="Remove" style="color: inherit;">
													<i class="far fa-trash-alt"></i>
												</button>
											</form>
										</td>
										<td class="product-image">
											<img src="{{ asset($item->product->imgpath) }}" alt="{{ $item->product->name }}">
										</td>
										<td class="product-name">
											<a href="{{ route('products.show', $item->product) }}">{{ $item->product->name }}</a>
										</td>
										<td class="product-price">${{ number_format($item->product->price, 2) }}</td>
										<td class="product-quantity">
											<form method="POST" action="{{ route('cart.update', $item->product) }}" class="d-inline-flex align-items-center justify-content-center">
												@csrf
												@method('PUT')
												<input type="number" name="quantity" min="1" max="{{ $item->product->quantity }}" value="{{ $item->quantity }}" style="width: 70px;">
												<button type="submit" class="btn btn-sm btn-link">Update</button>
											</form>
										</td>
										<td class="product-total">${{ number_format($item->line_total, 2) }}</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					</div>
					<div class="mt-3">
						<form method="POST" action="{{ route('cart.clear') }}" class="d-inline" onsubmit="return confirm('Clear your entire cart?')">
							@csrf
							@method('DELETE')
							<button type="submit" class="bordered-btn">Clear Cart</button>
						</form>
						<a href="{{ route('products.index') }}" class="boxed-btn">Continue Shopping</a>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="total-section">
						<table class="total-table">
							<thead class="total-table-head">
								<tr class="table-total-row">
									<th>Total</th>
									<th>Price</th>
								</tr>
							</thead>
							<tbody>
								<tr class="total-data">
									<td><strong>Subtotal:</strong></td>
									<td>${{ number_format($subtotal, 2) }}</td>
								</tr>
								<tr class="total-data">
									<td><strong>Items:</strong></td>
									<td>{{ $items->sum('quantity') }}</td>
								</tr>
							</tbody>
						</table>
						<div class="cart-buttons mt-3">
							<a href="{{ route('checkout.create') }}" class="boxed-btn">Proceed to Checkout</a>
							<a href="{{ route('products.index') }}" class="boxed-btn black">Continue Shopping</a>
						</div>
					</div>
				</div>
			</div>
		@endif
	</div>
</div>
@endsection
