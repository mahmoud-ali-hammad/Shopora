@extends('layouts.admin')

@section('sidebar')
	<a href="{{ route('super-admin.admins.index') }}" class="active">Admins</a>
	<a href="{{ route('super-admin.admins.create') }}">Add Admin</a>
@endsection

@section('content')
	<div class="d-flex justify-content-between align-items-center mb-4">
		<div>
			<h1 class="h3 mb-1">Admins</h1>
			<p class="text-muted mb-0">Create and remove store admin accounts.</p>
		</div>
		<a href="{{ route('super-admin.admins.create') }}" class="btn btn-accent">Add Admin</a>
	</div>

	<div class="admin-card">
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead>
					<tr>
						<th>Name</th>
						<th>Email</th>
						<th>Created</th>
						<th class="text-right">Actions</th>
					</tr>
				</thead>
				<tbody>
					@forelse ($admins as $admin)
						<tr>
							<td>{{ $admin->name }}</td>
							<td>{{ $admin->email }}</td>
							<td>{{ $admin->created_at->format('M d, Y') }}</td>
							<td class="text-right">
								<form method="POST" action="{{ route('super-admin.admins.destroy', $admin) }}" onsubmit="return confirm('Remove this admin?')">
									@csrf
									@method('DELETE')
									<button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
								</form>
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="4" class="text-center text-muted py-4">No admins yet. Add your first admin.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection
