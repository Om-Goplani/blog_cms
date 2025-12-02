@extends('admin.layout.app')

@section('main-content')

<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Users</h1>
    </div>
    <!--End of Page Heading-->

    <div class="row">
        <div class="col-md-12">
            @include('admin.layout._alert-message')
            <table class="table table-bordered">
                <thead>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Email Verified at</th>
                    <th>Role</th>
                    <th>Actions</th>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{$user->id}}</td>
                            <td>{{$user->name}}</td>
                            <td>{{$user->email}}</td>
                            <td>{{$user->email_verified_at}}</td>
                            <td>{{$user->role}}</td>
                            <td>
                                @if ($user->role == 'super_admin')
                                <p>you are super ADMIN</p>
                            @elseif ($user->role == 'admin')
                                 <button class="btn btn-danger" data-toggle="modal" data-target="#revokeModal" onclick="revokeModalHelper('{{route('admin.users.revoke', $user->id) }}' )">
                                    Remove from admin
                                </button>
                            @else
                                <button class="btn btn-primary"data-toggle="modal" data-target="#approveModal" onclick="approveModalHelper('{{route('admin.users.approve', $user->id) }}' )">
                                    Make As Admin
                                </button>
                            @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{$users->links('vendor.pagination.bootstrap-5')}}
        </div>
    </div>
</div>

<!-- Make Admin Modal-->
<div class="modal fade" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel"
aria-hidden="true">
<div class="modal-dialog" role="document">
   <form method="POST" action="{{ route('admin.users.approve', $user->id)}}" id="approveForm">
       @csrf
       @method('PUT')
       <div class="modal-content">
           <div class="modal-header">
               <h5 class="modal-title" id="approveModalLabel">Make Admin....?</h5>
               <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                   <span aria-hidden="true">×</span>
               </button>
           </div>
           <div class="modal-body">Are you sure you want to make this user as admin...?</div>
           <div class="modal-footer">
               <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
               <button class="btn btn-primary" type="submit">Make Admin</button>
           </div>
       </div>
   </form>
</div>
</div>
<!-- End  of Approve modal -->

<!-- Revoke Modal-->
<div class="modal fade" id="revokeModal" tabindex="-1" role="dialog" aria-labelledby="revokeModalLabel"
aria-hidden="true">
<div class="modal-dialog" role="document">
   <form method="POST" action="{{ route('admin.users.revoke', $user->id)}}" id="revokeForm">
       @csrf
       @method('PUT')
       <div class="modal-content">
           <div class="modal-header">
               <h5 class="modal-title" id="revokeModalLabel">Make Admin....?</h5>
               <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                   <span aria-hidden="true">×</span>
               </button>
           </div>
           <div class="modal-body">Are you sure you want to change the role of this user...?</div>
           <div class="modal-footer">
               <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
               <button class="btn btn-primary" type="submit">Revoke as Admin</button>
           </div>
       </div>
   </form>
</div>
</div>
<!-- End of Revoke Modal -->
@endsection

@section('scripts')
<script>
    function approveModalHelper(url)
    {
        document.getElementById("approveForm").setAttribute('action', url);
    }

    function revokeModalHelper(url)
    {
        document.getElementById("revokeForm").setAttribute('action', url);
    }
</script>

@endsection


