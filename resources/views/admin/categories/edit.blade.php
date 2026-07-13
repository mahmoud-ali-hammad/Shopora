@extends('layouts.admin')

@section('sidebar')
	@include('admin.partials.nav', ['active' => 'categories'])
@endsection

@section('content')
	<div class="mb-4">
		<h1 class="h3 mb-1">Edit Category</h1>
		<p class="text-muted mb-0">Update category details.</p>
	</div>

	<div class="admin-card" style="max-width: 640px;">
		<form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
			@csrf
			@method('PUT')
			@include('admin.categories._form')
			<button type="submit" class="btn btn-accent">Save Changes</button>
			<a href="{{ route('admin.categories.index') }}" class="btn btn-link">Cancel</a>
		</form>
	</div>
@endsection
