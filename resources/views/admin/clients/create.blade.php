@extends('layouts.admin')

@section('sidebar')
	@include('admin.partials.nav', ['active' => 'clients'])
@endsection

@section('content')
	<div class="mb-4">
		<h1 class="h3 mb-1">Add Client</h1>
		<p class="text-muted mb-0">Create a new client account.</p>
	</div>

	<div class="admin-card" style="max-width: 560px;">
		<form method="POST" action="{{ route('admin.clients.store') }}">
			@csrf
			@include('admin.clients._form')
			<button type="submit" class="btn btn-accent">Create Client</button>
			<a href="{{ route('admin.clients.index') }}" class="btn btn-link">Cancel</a>
		</form>
	</div>
@endsection
