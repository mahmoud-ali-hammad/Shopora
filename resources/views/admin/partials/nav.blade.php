<a href="{{ route('admin.dashboard') }}" class="{{ ($active ?? '') === 'dashboard' ? 'active' : '' }}">Dashboard</a>
<a href="{{ route('admin.orders.index') }}" class="{{ ($active ?? '') === 'orders' ? 'active' : '' }}">Orders</a>
<a href="{{ route('admin.categories.index') }}" class="{{ ($active ?? '') === 'categories' ? 'active' : '' }}">Categories</a>
<a href="{{ route('admin.products.index') }}" class="{{ ($active ?? '') === 'products' ? 'active' : '' }}">Products</a>
<a href="{{ route('admin.clients.index') }}" class="{{ ($active ?? '') === 'clients' ? 'active' : '' }}">Clients</a>
<a href="{{ route('admin.analytics') }}" class="{{ ($active ?? '') === 'analytics' ? 'active' : '' }}">Analytics</a>
