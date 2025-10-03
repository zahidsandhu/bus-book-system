@extends('layouts.admin_app')
@section('content')
@section('title', 'Discount | List')

<style scoped>
.box-shadow{
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
}
</style>

<link href="{{ asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Discount</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard.view') }}"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Discount List</li>
            </ol>
        </nav>
    </div>
</div>

<h6 class="mb-0 text-uppercase">All Discounts List Here</h6>
<hr>
<div class="row mb-2">
    <div class="col-12 col-lg-12">
        <a href="{{ route('admin.apply.discount.view') }}" class="btn btn-primary btn-sm float-end box-shadow">
            <i class="me-1 bx bx-plus"></i> Apply Biscount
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
                        <th>From Date</th>
                        <th>To Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Route</th>
                        <th>Apply On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>
                            <div class="dropdown text-center mb-2">
                                <a type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="fadeIn animated bx bx-dots-horizontal"></i>
                                </a>
                                <div class="dropdown-menu box-shadow" aria-labelledby="dropdownMenuButton">
                                    
                                
                                <a class="dropdown-item d-flex align-items-center delete"
                                       href="">
                                        <i class="bx bx-x me-1"></i><span>Delete</span>
                                    </a>
                                
                                </div>
                            </div>
                        </td>
                    </tr>
                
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
