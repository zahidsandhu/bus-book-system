@extends('layouts.admin_app')
@section('content')
@section('title', 'User | List')

<style scoped>
.box-shadow{
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
}
</style>

<link href="{{ asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Users</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard.view') }}"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">User List</li>
            </ol>
        </nav>
    </div>
</div>

<h6 class="mb-0 text-uppercase">All Users List Here</h6>
<hr>
<div class="row mb-2">
    <div class="col-12 col-lg-12">
        <a href="{{ route('admin.add.user.view') }}" class="btn btn-primary btn-sm float-end box-shadow">
            <i class="me-1 bx bx-user-plus"></i> Add User
        </a>
    </div>
</div>
<div class="card box-shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Terminal</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>CNIC</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($user_list as $key => $value)
                
                    @php
                        $id = base64_encode($value?->id);
                    @endphp
                    
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge bg-primary">{{$value?->terminal?->terminal_name}}</span> 
                            {{ $value?->city_terminal }} 
                        </td>
                        <td>{{ $value?->username }}</td>
                        <td>{{ $value?->phone_no }}</td>
                        <td>{{ $value?->cnic_no }}</td>
                        <td>
                            @if($value?->gender == 'male')
                                <span class="badge bg-success"><i class="bx bx-male me-1"></i>Male</span>
                            @else
                                <span class="badge bg-warning"><i class="bx bx-female me-1"></i>Female</span>
                            @endif
                        </td>
                        <td>{{ $value?->email }}</td>
                        <td>
                            @if($value?->status == 1)
                                <span class="badge bg-success">Active</span>
                            @elseif($value?->status == 0)
                                <span class="badge bg-danger">Ban</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown text-center mb-2">
                                <a type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="fadeIn animated bx bx-dots-horizontal"></i>
                                </a>
                                <div class="dropdown-menu box-shadow" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item d-flex align-items-center"
                                        href="{{ route('admin.edit.user.view', $id) }}">
                                        <i class="bx bx-edit-alt me-1"></i><span>Edit</span>
                                    </a>
                                @if($value?->status == 0)
                                    <a class="dropdown-item d-flex align-items-center"
                                        href="{{ route('admin.active.ban.user.action',['id' => $id, 'status' => base64_encode(1)]) }}">
                                        <i class="bx bx-check me-1"></i><span>Active</span>
                                    </a>
                                @endif
                                
                                @if($value?->status == 1)
                                    <a class="dropdown-item d-flex align-items-center "
                                        href="{{ route('admin.active.ban.user.action',['id' => $id, 'status' => base64_encode(0)]) }}">
                                        <i class="bx bx-x me-1"></i><span>Ban</span>
                                    </a>
                                @endif
                                
                                    <a class="dropdown-item d-flex align-items-center delete d-none" 
                                        href="">
                                        <i class="bx bx-trash me-1"></i><span>Delete</span>
                                    </a>

                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>

<script src="{{ asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.table').DataTable();
    });
</script>
@endsection
