@extends('layouts.master')

@section('content')
<div class="checkout-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">
					<h3><span class="orange-text">Check</span> Out</h3>
					<p>Enter your shipping details to place the order.</p>
				</div>
			</div>
		</div>

		@if (session('error'))
			<div class="alert alert-danger text-center">{{ session('error') }}</div>
		@endif
		@if ($errors->any())
			<div class="alert alert-danger">
				<ul class="mb-0">
					@foreach ($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
		@endif

		<div class="row">
			<div class="col-lg-8">
				<div class="checkout-accordion-wrap">
					<form method="POST" action="{{ route('checkout.store') }}" class="contact-form">
						@csrf
						<p>
							<input type="text" name="shipping_name" placeholder="Full name" value="{{ old('shipping_name', $user->name) }}" required>
						</p>
						<p>
							<input type="text" name="shipping_phone" placeholder="Phone number" value="{{ old('shipping_phone') }}" required>
						</p>
						<p>
							<input type="text" name="shipping_city" placeholder="City" value="{{ old('shipping_city') }}" required>
						</p>
						<p>
							<textarea name="shipping_address" rows="4" placeholder="Shipping address" required>{{ old('shipping_address') }}</textarea>
						</p>
						<p>
							<textarea name="notes" rows="3" placeholder="Order notes (optional)">{{ old('notes') }}</textarea>
						</p>
						<p>
							<button type="submit" class="boxed-btn">Place Order</button>
							<a href="{{ route('cart.index') }}" class="bordered-btn">Back to Cart</a>
						</p>
					</form>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="order-details-wrap">
					<table class="order-details">
						<thead>
							<tr>
								<th>Product</th>
								<th>Total</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($items as $item)
								<tr>
									<td>{{ $item->product->name }} × {{ $item->quantity }}</td>
									<td>${{ number_format($item->line_total, 2) }}</td>
								</tr>
							@endforeach
							<tr>
								<td><strong>Subtotal</strong></td>
								<td><strong>${{ number_format($subtotal, 2) }}</strong></td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
