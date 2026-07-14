@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">
					<h3><span class="orange-text">My</span> Orders</h3>
					<p>Track your past Shopora purchases.</p>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-lg-10 offset-lg-1">
				@forelse ($orders as $order)
					<div class="single-product-item text-left mb-4" style="padding: 25px;">
						<div class="d-flex justify-content-between align-items-center flex-wrap">
							<div>
								<h4 class="mb-1">Order #{{ $order->id }}</h4>
								<p class="mb-1 text-muted">{{ $order->created_at->format('M d, Y H:i') }}</p>
								<p class="mb-0">
									Status: <strong>{{ $order->status->label() }}</strong>
									· {{ $order->items_count }} item(s)
									· ${{ number_format($order->total, 2) }}
								</p>
							</div>
							<a href="{{ route('orders.show', $order) }}" class="boxed-btn mt-2">View details</a>
						</div>
					</div>
				@empty
					<div class="text-center">
						<p>You have not placed any orders yet.</p>
						<a href="{{ route('products.index') }}" class="boxed-btn">Browse Products</a>
					</div>
				@endforelse
			</div>
		</div>
	</div>
</div>
@endsection
