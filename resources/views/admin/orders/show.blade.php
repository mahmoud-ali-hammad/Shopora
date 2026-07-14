@extends('layouts.admin')

@section('sidebar')
	@include('admin.partials.nav', ['active' => 'orders'])
@endsection

@section('content')
	<div class="d-flex justify-content-between align-items-center mb-4">
		<div>
			<h1 class="h3 mb-1">Order #{{ $order->id }}</h1>
			<p class="text-muted mb-0">Placed {{ $order->created_at->format('M d, Y H:i') }}</p>
		</div>
		<a href="{{ route('admin.orders.index') }}" class="btn btn-link">Back to Orders</a>
	</div>

	<div class="row">
		<div class="col-lg-4 mb-4">
			<div class="admin-card">
				<h2 class="h5 mb-3">Client</h2>
				<p class="mb-1"><strong>{{ $order->user->name ?? 'Deleted user' }}</strong></p>
				<p class="text-muted mb-0">{{ $order->user->email ?? '—' }}</p>
			</div>
		</div>
		<div class="col-lg-4 mb-4">
			<div class="admin-card">
				<h2 class="h5 mb-3">Shipping</h2>
				<p class="mb-1">{{ $order->shipping_name }}</p>
				<p class="mb-1">{{ $order->shipping_phone }}</p>
				<p class="mb-1">{{ $order->shipping_city }}</p>
				<p class="mb-0">{{ $order->shipping_address }}</p>
				@if ($order->notes)
					<hr>
					<p class="mb-0"><strong>Notes:</strong> {{ $order->notes }}</p>
				@endif
			</div>
		</div>
		<div class="col-lg-4 mb-4">
			<div class="admin-card">
				<h2 class="h5 mb-3">Update status</h2>
				<form method="POST" action="{{ route('admin.orders.update', $order) }}">
					@csrf
					@method('PUT')
					<div class="form-group mb-3">
						<select name="status" class="form-control" required>
							@foreach ($statuses as $status)
								<option value="{{ $status->value }}" @selected($order->status === $status)>
									{{ $status->label() }}
								</option>
							@endforeach
						</select>
					</div>
					<button type="submit" class="btn btn-accent">Save Status</button>
				</form>
				<p class="text-muted small mt-3 mb-0">
					Cancelling an order restores item quantities to stock.
				</p>
			</div>
		</div>
	</div>

	<div class="admin-card">
		<div class="d-flex justify-content-between align-items-center mb-3">
			<h2 class="h5 mb-0">Items</h2>
			<strong>Total: ${{ number_format($order->total, 2) }}</strong>
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead>
					<tr>
						<th>Product</th>
						<th>Unit price</th>
						<th>Qty</th>
						<th>Line total</th>
					</tr>
				</thead>
				<tbody>
					@foreach ($order->items as $item)
						<tr>
							<td>{{ $item->product_name }}</td>
							<td>${{ number_format($item->unit_price, 2) }}</td>
							<td>{{ $item->quantity }}</td>
							<td>${{ number_format($item->line_total, 2) }}</td>
						</tr>
					@endforeach
				</tbody>
			</table>
		</div>
	</div>
@endsection
