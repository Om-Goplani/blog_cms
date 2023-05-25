@extends('admin.layout.app')

@section('main-content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Tags</h1>
    </div>
    <!--End of Page Heading-->

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('admin.tags.update', $tag->id)}}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="name" class="form-label">Name</label>
                            <input
                            type="text"
                            value = "{{ old('name', $tag->name)}}"
                            class="form-control @error('name') border-danger text-danger @enderror"
                            placeholder="Enter Tag Name"
                            id="name"
                            name="name">
                            @error('name')
                                <span class="text-danger">
                                    {{ $errors->first('name')}}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary" name="UpdateTag">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
