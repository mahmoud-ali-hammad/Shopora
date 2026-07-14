@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">
					<h3><span class="orange-text">Thank</span> You</h3>
					<p>Your order #{{ $order->id }} has been placed successfully.</p>
				</div>

				@if (session('success'))
					<div class="alert alert-success">{{ session('success') }}</div>
				@endif

				<div class="single-product-content text-left">
					<p><strong>Status:</strong> {{ $order->status->label() }}</p>
					<p><strong>Total:</strong> ${{ number_format($order->total, 2) }}</p>
					<p><strong>Ship to:</strong> {{ $order->shipping_name }}, {{ $order->shipping_city }}</p>
					<p><strong>Address:</strong> {{ $order->shipping_address }}</p>
					<p><strong>Phone:</strong> {{ $order->shipping_phone }}</p>

					<h4 class="mt-4">Items</h4>
					<ul>
						@foreach ($order->items as $item)
							<li>{{ $item->product_name }} × {{ $item->quantity }} — ${{ number_format($item->line_total, 2) }}</li>
						@endforeach
					</ul>

<div class="single-product-form mt-4">
						<a href="{{ route('orders.show', $order) }}" class="boxed-btn">View Order</a>
						<a href="{{ route('orders.index') }}" class="boxed-btn">My Orders</a>
						<a href="{{ route('products.index') }}" class="bordered-btn">Continue Shopping</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
