@extends('admin.layout.app')

@section('main-content')

<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Categories</h1>
        <a href="{{ route('admin.categories.create')}}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
            class="fas fa-download fa-sm text-white-50"></i>Add New Category</a>
    </div>
    <!--End of Page Heading-->

    @include('admin.layout._alert-message')

    <div class="row">
        <div class="col-md-12">
            <table class="table table-bordered">
                <thead>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Post Count</th>
                    <th>Actions</th>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{$category->id}}</td>
                            <td>{{$category->name}}</td>
                            <td> 0 </td>
                            <td>
                                <a href="{{ route('admin.categories.edit', $category->id)}}" class="btn btn-primary"><i class="fas fa-pen"></i></a>
                                <a href="{{ route('admin.categories.destroy', $category->id)}}" class="btn btn-danger"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{$categories->links('vendor.pagination.bootstrap-5')}}
        </div>
    </div>
</div>
@endsection
