@php($client = $client ?? null)
@php($editing = $editing ?? false)
<div class="form-group mb-3">
	<label for="name">Name</label>
	<input id="name" type="text" name="name" class="form-control" value="{{ old('name', $client->name ?? '') }}" required>
</div>
<div class="form-group mb-3">
	<label for="email">Email</label>
	<input id="email" type="email" name="email" class="form-control" value="{{ old('email', $client->email ?? '') }}" required>
</div>
<div class="form-group mb-3">
	<label for="password">{{ $editing ? 'New password (optional)' : 'Password' }}</label>
	<input id="password" type="password" name="password" class="form-control" @required(! $editing)>
</div>
<div class="form-group mb-4">
	<label for="password_confirmation">Confirm password</label>
	<input id="password_confirmation" type="password" name="password_confirmation" class="form-control" @required(! $editing)>
</div>
