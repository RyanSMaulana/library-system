<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index() {
        $title = 'Daftar Kategori';
        $description = 'Daftar kategori yang tersedia di perpustakaan:';
        $categories = Category::withCount('books')->orderBy('name')->get();

        return view('categories.index', compact('title', 'description','categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil disimpan.');
    }
}
