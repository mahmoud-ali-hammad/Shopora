@extends('layouts.admin')

@section('sidebar')
	@include('admin.partials.nav', ['active' => 'dashboard'])
@endsection

@section('content')
	<div class="mb-4">
		<h1 class="h3 mb-1">Dashboard</h1>
		<p class="text-muted mb-0">Store overview and recent activity.</p>
	</div>

<div class="stat-grid">
		<div class="stat-card">
			<div class="label">Categories</div>
			<div class="value">{{ $stats['categories'] }}</div>
		</div>
		<div class="stat-card">
			<div class="label">Products</div>
			<div class="value">{{ $stats['products'] }}</div>
		</div>
		<div class="stat-card">
			<div class="label">Clients</div>
			<div class="value">{{ $stats['clients'] }}</div>
		</div>
		<div class="stat-card">
			<div class="label">Pending orders</div>
			<div class="value">{{ $stats['pending_orders'] }}</div>
		</div>
		<div class="stat-card">
			<div class="label">Low stock</div>
			<div class="value">{{ $stats['low_stock'] }}</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-6 mb-4">
			<div class="admin-card">
				<h2 class="h5 mb-3">Recent orders</h2>
				@forelse ($recentOrders as $order)
					<div class="d-flex justify-content-between border-bottom py-2">
						<div>
							<a href="{{ route('admin.orders.show', $order) }}"><strong>Order #{{ $order->id }}</strong></a>
							<div class="text-muted small">{{ $order->user->name ?? 'Deleted user' }} · {{ $order->status->label() }}</div>
						</div>
						<span>${{ number_format($order->total, 2) }}</span>
					</div>
				@empty
					<p class="text-muted mb-0">No orders yet.</p>
				@endforelse
			</div>
		</div>
		<div class="col-lg-6 mb-4">
			<div class="admin-card">
				<h2 class="h5 mb-3">Recent products</h2>
				@forelse ($recentProducts as $product)
					<div class="d-flex justify-content-between border-bottom py-2">
						<div>
							<strong>{{ $product->name }}</strong>
							<div class="text-muted small">{{ $product->category->name ?? 'Uncategorized' }}</div>
						</div>
						<span>${{ number_format($product->price, 2) }}</span>
					</div>
				@empty
					<p class="text-muted mb-0">No products yet.</p>
				@endforelse
			</div>
		</div>
	</div>
@endsection
