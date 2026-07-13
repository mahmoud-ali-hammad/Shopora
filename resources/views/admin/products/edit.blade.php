@extends('layouts.admin')

@section('sidebar')
	@include('admin.partials.nav', ['active' => 'products'])
@endsection

@section('content')
	<div class="mb-4">
		<h1 class="h3 mb-1">Edit Product</h1>
		<p class="text-muted mb-0">Update product details.</p>
	</div>

	<div class="admin-card" style="max-width: 720px;">
		<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
			@csrf
			@method('PUT')
			@include('admin.products._form')
			<button type="submit" class="btn btn-accent">Save Changes</button>
			<a href="{{ route('admin.products.index') }}" class="btn btn-link">Cancel</a>
		</form>
	</div>
@endsection
