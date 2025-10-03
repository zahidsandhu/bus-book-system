@extends('layouts.admin_app')
@section('content')
@section('title', 'Terminal | List')

<style scoped>
.box-shadow{
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
}
</style>

<link href="{{ asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">buses</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard.view') }}"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Termianl List</li>
            </ol>
        </nav>
    </div>
</div>

<h6 class="mb-0 text-uppercase">All Terminals List Here</h6>
<hr>
<div class="row mb-2">
    <div class="col-12 col-lg-12">
        <a href="{{ route('admin.add.terminal.view') }}" class="btn btn-primary btn-sm float-end box-shadow">
            <i class="me-1 bx bx-user-plus"></i> Add Terminal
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
                        <th>From City</th>
                        <th>To City</th>
                        <th>Terminal Name</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($terminal_list as $terminal)
                    
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $terminal?->terminal_name }}</td>
                        <td>{{ $terminal?->to_city_name }}</td>
                        <td>
                            @if(count($terminal?->terminalStop) > 0)
                                <select>
                                    @foreach($terminal?->terminalStop as $value)
                                    <optgroup label="{{ $value?->city_terminal_name }}">
                                        @foreach($value->stops as $stop)
                                            <option>{{$stop?->stop_name}}</option>
                                        @endforeach
                                    </optgroup>
                                    @endforeach
                                </select>
                            @endif
                             
                        </td>
                        <td>
                            @if($terminal?->status == 1)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Ban</span>
                            @endif
                        </td>
                        <td>
                             @php
                                    $id = base64_encode($terminal?->id);
                                    $name = base64_encode($terminal?->terminal_name);
                                    $activeStatus = base64_encode(1);
                                    $banStatus = base64_encode(0);
                                @endphp
                            <div class="dropdown text-center mb-2">
                                <a type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="fadeIn animated bx bx-dots-horizontal"></i>
                                </a>
                                <div class="dropdown-menu box-shadow" aria-labelledby="dropdownMenuButton">
                                    @if($terminal?->status == 1)
                                    <a class="dropdown-item d-flex align-items-center"
                                        href="{{ route('admin.edit.terminal.view', $id) }}">
                                        <i class="bx bx-edit-alt me-1"></i><span>Edit</span>
                                    </a>
                                    @endif
                                    
                                    <!--<a class="dropdown-item d-flex align-items-center"-->
                                    <!--    href=" route('admin.add.terminal.fare.view', $name) }}">-->
                                    <!--    <i class="bx bx-money me-1"></i><span>Add Fare</span>-->
                                    <!--</a>-->
                                    
                                    <a class="dropdown-item d-flex align-items-center"
                                        href=" {{ route('admin.add.terminal.time.view', $id) }}">
                                        <i class="bx bx-time me-1"></i><span>Add Fare</span>
                                    </a>
                               
                                
                                @if($terminal?->status == 0)
                                    <a class="dropdown-item d-flex align-items-center" 
                                        href="{{ route('admin.active.or.ban.terminal',['id' => $id, 'status' => $activeStatus]) }}">
                                        <i class="bx bx-check me-1"></i><span>Active</span>
                                    </a>
                                @endif
                                
                                @if($terminal?->status == 1)
                                    <a class="dropdown-item d-flex align-items-center" 
                                        href="{{ route('admin.active.or.ban.terminal',['id' => $id, 'status' => $banStatus]) }}">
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
