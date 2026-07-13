@extends('layouts.admin')

@section('sidebar')
	@include('admin.partials.nav', ['active' => 'products'])
@endsection

@section('content')
	<div class="d-flex justify-content-between align-items-center mb-4">
		<div>
			<h1 class="h3 mb-1">Products</h1>
			<p class="text-muted mb-0">Create and manage store products.</p>
		</div>
		<a href="{{ route('admin.products.create') }}" class="btn btn-accent">Add Product</a>
	</div>

	<div class="admin-card">
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead>
					<tr>
						<th>Name</th>
						<th>Category</th>
						<th>Price</th>
						<th>Qty</th>
						<th class="text-right">Actions</th>
					</tr>
				</thead>
				<tbody>
					@forelse ($products as $product)
						<tr>
							<td>{{ $product->name }}</td>
							<td>{{ $product->category->name ?? '—' }}</td>
							<td>${{ number_format($product->price, 2) }}</td>
							<td>{{ $product->quantity }}</td>
							<td class="text-right">
								<a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
								<form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Delete this product?')">
									@csrf
									@method('DELETE')
									<button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
								</form>
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="5" class="text-center text-muted py-4">No products yet.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection
