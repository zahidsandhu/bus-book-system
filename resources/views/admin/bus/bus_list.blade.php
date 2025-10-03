@extends('layouts.admin_app')
@section('content')
@section('title', 'Bus | List')

<style scoped>
.box-shadow{
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
}
</style>

<link href="{{ asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Buses</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard.view') }}"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Bus List</li>
            </ol>
        </nav>
    </div>
</div>

<h6 class="mb-0 text-uppercase">All Buses List Here</h6>
<hr>
<div class="row mb-2">
    <div class="col-12 col-lg-12">
        <a href="{{ route('admin.add.bus.view') }}" class="btn btn-primary btn-sm float-end box-shadow">
            <i class="me-1 bx bx-plus"></i> Add Bus
        </a>
    </div>
</div>
<div class="card box-shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Bus Name</th>
                        <th>Bus Number</th>
                        <th>UAN Number</th>
                        <th>Seats</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($bus_list as $bus)
                    @php
                        $id = base64_encode($bus?->id);
                        $activeStatus = base64_encode(1);
                        $banStatus = base64_encode(0);
                    @endphp
                    <tr>
                        <td>{{ $bus?->bus_name }}</td>
                        <td>{{ $bus?->bus_no }}</td>
                        <td>
                            @if($bus?->uan_no !='')
                                {{ $bus?->uan_no }}
                            @else
                                <span class="badge bg-danger">Not added yet</span>
                            @endif
                        </td>
                        <td>{{ $bus?->seats }}</td>
                        <td>{{ $bus?->type }}</td>
                        <td>
                            @if($bus?->status == 1)
                             <span class="badge bg-success">Active</span>
                            @else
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
                                        href="{{ route('admin.edit.bus.view', $id) }}">
                                        <i class="bx bx-edit-alt me-1"></i><span>Edit</span>
                                    </a>
                                @if($bus?->status == 0)
                                    <a class="dropdown-item d-flex align-items-center" 
                                        href="{{ route('admin.active.or.ban.bus', ['id' => $id, 'status' => $activeStatus]) }}">
                                        <i class="bx bx-check me-1"></i><span>Active</span>
                                    </a>
                                @endif
                                
                                @if($bus?->status == 1)
                                    <a class="dropdown-item d-flex align-items-center"
                                        href="{{ route('admin.active.or.ban.bus', ['id' => $id, 'status' => $banStatus]) }}">
                                        <i class="bx bx-x me-1"></i><span>Ban</span>
                                    </a>
                                @endif
                                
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
