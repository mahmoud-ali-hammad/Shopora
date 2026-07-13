@php($product = $product ?? null)
<div class="form-group mb-3">
	<label for="name">Name</label>
	<input id="name" type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
</div>
<div class="form-group mb-3">
	<label for="category_id">Category</label>
	<select id="category_id" name="category_id" class="form-control" required>
		<option value="">Select category</option>
		@foreach ($categories as $category)
			<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>
				{{ $category->name }}
			</option>
		@endforeach
	</select>
</div>
<div class="form-row">
	<div class="form-group col-md-6 mb-3">
		<label for="price">Price</label>
		<input id="price" type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" required>
	</div>
	<div class="form-group col-md-6 mb-3">
		<label for="quantity">Quantity</label>
		<input id="quantity" type="number" min="0" name="quantity" class="form-control" value="{{ old('quantity', $product->quantity ?? 0) }}" required>
	</div>
</div>
<div class="form-group mb-3">
	<label for="description">Description</label>
	<textarea id="description" name="description" class="form-control" rows="4" required>{{ old('description', $product->description ?? '') }}</textarea>
</div>
<div class="form-group mb-3">
	<label for="image">Image upload</label>
	<input id="image" type="file" name="image" class="form-control-file" accept="image/*">
</div>
<div class="form-group mb-4">
	<label for="imgpath">Or image path</label>
	<input id="imgpath" type="text" name="imgpath" class="form-control" value="{{ old('imgpath', $product->imgpath ?? '') }}" placeholder="assets/img/products/example.jpg">
</div>
