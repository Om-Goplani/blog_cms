<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tags\CreateTagRequest;
use App\Models\Tags;
use Illuminate\Http\Request;

class TagsController extends Controller
{
    public function index(){

        $tags = Tags::latest()->paginate(2);
        return view('admin.tags.index', compact('tags'));
    }
    public function create()
    {
        return view('admin.tags.create');
    }
    public function store(CreateTagRequest $request)
    {
        Tags::create([
            'name' => $request->name
        ]);

        session()->flash('success', 'Tag created successfully....');
        return redirect(route('admin.tags.index'));
    }
    public function edit(string $id)
    {

    }
    public function update(Request $request, string $id)
    {

    }


}
