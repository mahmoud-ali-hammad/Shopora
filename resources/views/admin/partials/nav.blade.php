<a href="{{ route('admin.dashboard') }}" class="{{ ($active ?? '') === 'dashboard' ? 'active' : '' }}">Dashboard</a>
<a href="{{ route('admin.categories.index') }}" class="{{ ($active ?? '') === 'categories' ? 'active' : '' }}">Categories</a>
<a href="{{ route('admin.products.index') }}" class="{{ ($active ?? '') === 'products' ? 'active' : '' }}">Products</a>
