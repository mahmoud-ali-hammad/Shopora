@extends('layouts.admin')

@section('sidebar')
	@include('admin.partials.nav', ['active' => 'clients'])
@endsection

@section('content')
	<div class="d-flex justify-content-between align-items-center mb-4">
		<div>
			<h1 class="h3 mb-1">Clients</h1>
			<p class="text-muted mb-0">Add, edit, and remove client accounts.</p>
		</div>
		<a href="{{ route('admin.clients.create') }}" class="btn btn-accent">Add Client</a>
	</div>

	<div class="admin-card">
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead>
					<tr>
						<th>Name</th>
						<th>Email</th>
						<th>Joined</th>
						<th class="text-right">Actions</th>
					</tr>
				</thead>
				<tbody>
					@forelse ($clients as $client)
						<tr>
							<td>{{ $client->name }}</td>
							<td>{{ $client->email }}</td>
							<td>{{ $client->created_at->format('M d, Y') }}</td>
							<td class="text-right">
								<a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
								<form method="POST" action="{{ route('admin.clients.destroy', $client) }}" class="d-inline" onsubmit="return confirm('Remove this client?')">
									@csrf
									@method('DELETE')
									<button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
								</form>
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="4" class="text-center text-muted py-4">No clients yet.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection
