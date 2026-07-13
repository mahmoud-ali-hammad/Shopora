@extends('layouts.admin')

@section('sidebar')
	@include('admin.partials.nav', ['active' => 'analytics'])
@endsection

@section('content')
	<div class="mb-4">
		<h1 class="h3 mb-1">Client Analytics</h1>
		<p class="text-muted mb-0">Insights about clients and store catalog health.</p>
	</div>

	<div class="stat-grid">
		<div class="stat-card">
			<div class="label">Total clients</div>
			<div class="value">{{ $stats['total_clients'] }}</div>
		</div>
		<div class="stat-card">
			<div class="label">New (30 days)</div>
			<div class="value">{{ $stats['new_clients_30d'] }}</div>
		</div>
		<div class="stat-card">
			<div class="label">Products</div>
			<div class="value">{{ $stats['total_products'] }}</div>
		</div>
		<div class="stat-card">
			<div class="label">Catalog value</div>
			<div class="value">${{ number_format($stats['catalog_value'], 0) }}</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-6 mb-4">
			<div class="admin-card">
				<h2 class="h5 mb-3">Clients by month</h2>
				@forelse ($clientsByMonth as $month => $total)
					<div class="d-flex justify-content-between border-bottom py-2">
						<span>{{ $month }}</span>
						<strong>{{ $total }}</strong>
					</div>
				@empty
					<p class="text-muted mb-0">No client signups yet.</p>
				@endforelse
			</div>
		</div>
		<div class="col-lg-6 mb-4">
			<div class="admin-card">
				<h2 class="h5 mb-3">Products by category</h2>
				@forelse ($productsByCategory as $category)
					<div class="d-flex justify-content-between border-bottom py-2">
						<span>{{ $category->name }}</span>
						<strong>{{ $category->products_count }}</strong>
					</div>
				@empty
					<p class="text-muted mb-0">No categories yet.</p>
				@endforelse
			</div>
		</div>
	</div>

	<div class="admin-card">
		<h2 class="h5 mb-3">Latest clients</h2>
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead>
					<tr>
						<th>Name</th>
						<th>Email</th>
						<th>Joined</th>
					</tr>
				</thead>
				<tbody>
					@forelse ($recentClients as $client)
						<tr>
							<td>{{ $client->name }}</td>
							<td>{{ $client->email }}</td>
							<td>{{ $client->created_at->format('M d, Y H:i') }}</td>
						</tr>
					@empty
						<tr>
							<td colspan="3" class="text-center text-muted py-4">No clients yet.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection
