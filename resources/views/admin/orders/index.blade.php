@extends('layouts.admin')

@section('sidebar')
	@include('admin.partials.nav', ['active' => 'orders'])
@endsection

@section('content')
	<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
		<div>
			<h1 class="h3 mb-1">Orders</h1>
			<p class="text-muted mb-0">Review and update customer orders.</p>
		</div>
		<form method="GET" action="{{ route('admin.orders.index') }}" class="form-inline">
			<select name="status" class="form-control mr-2" onchange="this.form.submit()">
				<option value="">All statuses</option>
				@foreach ($statuses as $status)
					<option value="{{ $status->value }}" @selected($currentStatus === $status->value)>
						{{ $status->label() }}
					</option>
				@endforeach
			</select>
		</form>
	</div>

	<div class="admin-card">
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead>
					<tr>
						<th>#</th>
						<th>Client</th>
						<th>Total</th>
						<th>Items</th>
						<th>Status</th>
						<th>Placed</th>
						<th class="text-right">Actions</th>
					</tr>
				</thead>
				<tbody>
					@forelse ($orders as $order)
						<tr>
							<td>{{ $order->id }}</td>
							<td>
								{{ $order->user->name ?? 'Deleted user' }}
								<div class="text-muted small">{{ $order->user->email ?? '' }}</div>
							</td>
							<td>${{ number_format($order->total, 2) }}</td>
							<td>{{ $order->items_count }}</td>
							<td>{{ $order->status->label() }}</td>
							<td>{{ $order->created_at->format('M d, Y H:i') }}</td>
							<td class="text-right">
								<a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">View</a>
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="7" class="text-center text-muted py-4">No orders found.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection
