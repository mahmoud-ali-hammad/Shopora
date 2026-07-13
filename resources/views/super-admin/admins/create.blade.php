@extends('layouts.admin')

@section('sidebar')
	<a href="{{ route('super-admin.admins.index') }}">Admins</a>
	<a href="{{ route('super-admin.admins.create') }}" class="active">Add Admin</a>
@endsection

@section('content')
	<div class="mb-4">
		<h1 class="h3 mb-1">Add Admin</h1>
		<p class="text-muted mb-0">Create a new admin who can manage the store.</p>
	</div>

	<div class="admin-card" style="max-width: 560px;">
		<form method="POST" action="{{ route('super-admin.admins.store') }}">
			@csrf
			<div class="form-group mb-3">
				<label for="name">Name</label>
				<input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required>
			</div>
			<div class="form-group mb-3">
				<label for="email">Email</label>
				<input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required>
			</div>
			<div class="form-group mb-3">
				<label for="password">Password</label>
				<input id="password" type="password" name="password" class="form-control" required>
			</div>
			<div class="form-group mb-4">
				<label for="password_confirmation">Confirm Password</label>
				<input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
			</div>
			<button type="submit" class="btn btn-accent">Create Admin</button>
			<a href="{{ route('super-admin.admins.index') }}" class="btn btn-link">Cancel</a>
		</form>
	</div>
@endsection
