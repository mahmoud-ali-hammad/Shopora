@extends('layouts.master')

@section('content')
<div class="cart-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">
					<h3><span class="orange-text">Order</span> #{{ $order->id }}</h3>
					<p>Placed on {{ $order->created_at->format('M d, Y H:i') }}</p>
				</div>
			</div>
		</div>

		<div class="row mb-4">
			<div class="col-md-6">
				<div class="single-product-content">
					<h4>Shipping</h4>
					<p><strong>Name:</strong> {{ $order->shipping_name }}</p>
					<p><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
					<p><strong>City:</strong> {{ $order->shipping_city }}</p>
					<p><strong>Address:</strong> {{ $order->shipping_address }}</p>
					@if ($order->notes)
						<p><strong>Notes:</strong> {{ $order->notes }}</p>
					@endif
				</div>
			</div>
			<div class="col-md-6">
				<div class="single-product-content">
					<h4>Summary</h4>
					<p><strong>Status:</strong> {{ $order->status->label() }}</p>
					<p><strong>Total:</strong> ${{ number_format($order->total, 2) }}</p>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-lg-12">
				<div class="cart-table-wrap">
					<table class="cart-table">
						<thead class="cart-table-head">
							<tr class="table-head-row">
								<th class="product-name">Product</th>
								<th class="product-price">Unit price</th>
								<th class="product-quantity">Qty</th>
								<th class="product-total">Total</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($order->items as $item)
								<tr class="table-body-row">
									<td class="product-name">
										@if ($item->product)
											<a href="{{ route('products.show', $item->product) }}">{{ $item->product_name }}</a>
										@else
											{{ $item->product_name }}
										@endif
									</td>
									<td class="product-price">${{ number_format($item->unit_price, 2) }}</td>
									<td class="product-quantity">{{ $item->quantity }}</td>
									<td class="product-total">${{ number_format($item->line_total, 2) }}</td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div>
				<div class="mt-4 text-center">
					<a href="{{ route('orders.index') }}" class="boxed-btn">Back to Orders</a>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
