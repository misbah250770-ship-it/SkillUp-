<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('courses')->orderBy('id')->get();
        return view('admin.categories', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'name_en' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:400'],
            'description_en' => ['nullable', 'string', 'max:400'],
            'icon' => ['required', 'string', 'max:40'],
            'color' => ['required', 'string', 'max:20'],
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . random_int(10, 99);
        Category::create($validated);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'name_en' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:400'],
            'description_en' => ['nullable', 'string', 'max:400'],
            'icon' => ['required', 'string', 'max:40'],
            'color' => ['required', 'string', 'max:20'],
        ]);

        $category->update($validated);
        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
