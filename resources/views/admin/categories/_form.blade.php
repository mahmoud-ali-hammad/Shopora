@php($category = $category ?? null)
<div class="form-group mb-3">
	<label for="name">Name</label>
	<input id="name" type="text" name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required>
</div>
<div class="form-group mb-3">
	<label for="description">Description</label>
	<textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $category->description ?? '') }}</textarea>
</div>
<div class="form-group mb-3">
	<label for="image">Image upload</label>
	<input id="image" type="file" name="image" class="form-control-file" accept="image/*">
</div>
<div class="form-group mb-4">
	<label for="imgpath">Or image path</label>
	<input id="imgpath" type="text" name="imgpath" class="form-control" value="{{ old('imgpath', $category->imgpath ?? '') }}" placeholder="assets/img/categories/example.jpg">
</div>
