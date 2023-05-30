<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Categories\CreateCategoryRequest;
use App\Http\Requests\Categories\UpdateCategoryRequest;
use App\Http\Requests\Category\CreateCategoryRequest as CategoryCreateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{

    public function __construct()
    {
        $this->middleware(['validateAdmin'])->only(['edit','update','destroy','create']);
    }
    public function index()
    {
        $categories = Category::withCount('blogs')->latest('updated_at')->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }
    public function create()
    {
        return view('admin.categories.create');
    }
    public function store(CategoryCreateCategoryRequest $request)
    {
        // $data = request()->all();
        // request()->validate([
        //     'name' => 'required|min:3|max:255'
        // ]);
        $userId = auth()->user()->id;
        Category::create([
            'name' => $request->name,
            'created_by' => $userId,
            'last_updated_by'=> $userId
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
        $category->last_updated_by = auth()->user()->id;
        $category->save();

        session()->flash('success', 'Category updated successfully....');
        return redirect(route('admin.categories.index'));
    }

    public function show(string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,Category $category)
    {
        if($category->blogs->count() > 0) {
            session()->flash('error', 'Category cannot be deleted as it has posts assosciated');
            return redirect(route('admin.categories.index'));
        }
        $category->delete();
        session()->flash('success', 'Category Deleted successfully!');
        return redirect(route('admin.categories.index'));
    }
}
