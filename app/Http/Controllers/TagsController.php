<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tags\CreateTagRequest;
use App\Http\Requests\Tags\UpdateTagRequest;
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
        // $data = request()->all();
        // request()->validate([
        //     'name' => 'required|min:3|max:255'
        // ]);
        // $userId = auth()->user()->id;
        Tags::create([
            'name' => $request->name,
            // 'created_by' => $userId,
            // 'last_updated_by'=> $userId
        ]);

        session()->flash('success', 'Tag created successfully....');
        return redirect(route('admin.tags.index'));
    }
    public function edit(Tags $tag)
    {
        return view('admin.tags.edit', compact(['tag']));
    }
    public function update(UpdateTagRequest $request, Tags $tag)
    {
        $tag->name = $request->name;
        // $tag->last_updated_by = auth()->user()->id;
        $tag->save();

        session()->flash('success', 'Tag updated successfully....');
        return redirect(route('admin.tags.index'));
    }

    public function destroy(Request $request,Tags $tag)
    {
        //TODO: validate if there are post associated with this tag then dont delete. else proceed
        $tag->delete();
        session()->flash('success', 'Tag Deleted successfully!');
        return redirect(route('admin.tags.index'));
        
    }


}
