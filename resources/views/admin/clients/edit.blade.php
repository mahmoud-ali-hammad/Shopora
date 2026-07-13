@extends('layouts.admin')

@section('sidebar')
	@include('admin.partials.nav', ['active' => 'clients'])
@endsection

@section('content')
	<div class="mb-4">
		<h1 class="h3 mb-1">Edit Client</h1>
		<p class="text-muted mb-0">Update client account details.</p>
	</div>

	<div class="admin-card" style="max-width: 560px;">
		<form method="POST" action="{{ route('admin.clients.update', $client) }}">
			@csrf
			@method('PUT')
			@include('admin.clients._form', ['editing' => true])
			<button type="submit" class="btn btn-accent">Save Changes</button>
			<a href="{{ route('admin.clients.index') }}" class="btn btn-link">Cancel</a>
		</form>
	</div>
@endsection
