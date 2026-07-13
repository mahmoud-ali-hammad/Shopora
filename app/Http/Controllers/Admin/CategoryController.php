<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'title' => 'Categories',
            'categories' => Category::withCount('products')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'title' => 'Add Category',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'imgpath' => ['nullable', 'string', 'max:255'],
        ]);

        $imgpath = $validated['imgpath'] ?? null;

        if ($request->hasFile('image')) {
            $imgpath = $request->file('image')->store('uploads/categories', 'public');
        }

        Category::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'imgpath' => $imgpath ? (str_starts_with($imgpath, 'uploads/') ? 'storage/'.$imgpath : $imgpath) : null,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'title' => 'Edit Category',
            'category' => $category,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'imgpath' => ['nullable', 'string', 'max:255'],
        ]);

        $imgpath = $validated['imgpath'] ?? $category->imgpath;

        if ($request->hasFile('image')) {
            $stored = $request->file('image')->store('uploads/categories', 'public');
            $imgpath = 'storage/'.$stored;
        }

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'imgpath' => $imgpath,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Remove or reassign products in this category first.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category deleted.');
    }
}
