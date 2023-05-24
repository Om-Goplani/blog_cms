<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Categories\UpdateCategoryRequest;
use App\Http\Requests\Category\CreateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class categoriesController extends Controller
{

    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }
    public function create()
    {
        return view('admin.categories.create');
    }
    public function store(CreateCategoryRequest $request)
    {
        // $data = request()->all();
        // request()->validate([
        //     'name' => 'required|min:3|max:255'
        // ]);

        Category::create([
            'name' => $request->name
        ]);

        session()->flash('success', 'Category created successfully....');
        return redirect(route('admin.categories.index'));
    }
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact(['category']));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->name = $request->name;
        $category->save();

        session()->flash('success', 'Category Updated successfully....');
        return redirect(route('admin.categories.index'));
    }
    public function show(string $id)
    {
        //
    }
    public function destroy(string $id)
    {
        //
    }

}
