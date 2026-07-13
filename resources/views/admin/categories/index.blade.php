@extends('layouts.admin')

@section('sidebar')
	@include('admin.partials.nav', ['active' => 'categories'])
@endsection

@section('content')
	<div class="d-flex justify-content-between align-items-center mb-4">
		<div>
			<h1 class="h3 mb-1">Categories</h1>
			<p class="text-muted mb-0">Create and manage store categories.</p>
		</div>
		<a href="{{ route('admin.categories.create') }}" class="btn btn-accent">Add Category</a>
	</div>

	<div class="admin-card">
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead>
					<tr>
						<th>Name</th>
						<th>Products</th>
						<th>Description</th>
						<th class="text-right">Actions</th>
					</tr>
				</thead>
				<tbody>
					@forelse ($categories as $category)
						<tr>
							<td>{{ $category->name }}</td>
							<td>{{ $category->products_count }}</td>
							<td>{{ \Illuminate\Support\Str::limit($category->description, 60) }}</td>
							<td class="text-right">
								<a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
								<form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Delete this category?')">
									@csrf
									@method('DELETE')
									<button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
								</form>
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="4" class="text-center text-muted py-4">No categories yet.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection
