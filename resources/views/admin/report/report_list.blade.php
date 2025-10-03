@extends('layouts.admin_app')
@section('content')
@section('title', 'Report | List')

<style scoped>
.box-shadow{
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
}
</style>

<link href="{{ asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Reports</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard.view') }}"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Report List</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-12">
        <button id="searchBtn" class="btn btn-primary btn-sm float-end mb-2"> 
            <i class="bx bx-search me-1"></i>Search Here
        </button>
    </div>
    <div class="col-lg-12 d-none" id="targetDiv">
        <div class="card box-shadow">
            @if ($errors->any())
                <div class="help-block with-errors mt-2">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li class="text-danger">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card-body p-4">
                <h5 class="mb-4">Search Here</h5>
                <form action="" method="post">
                    @csrf
                    <div class="row mb-3">
                    
                        <div class="col-12 col-lg-4">
                            <label class='form-label fw-bold'>Date: <span class="text-danger ml-1"></span></label>
                            <div class="input-group flatpickr flatpickr-date" >
                              <input type="text" class="form-control" placeholder="Select date" value="" name="date" data-input >
                              <span class="input-group-text input-group-addon" data-toggle><i class="bx bx-calendar " style="font-size: 12px;" ></i></span>
                            </div>
                        </div>
                    
                        <div class="col-12 col-lg-4">
                            <label class="col-form-label fw-bold">
                                Bus <span class="text-danger me-1"></span>
                            </label>
                            <div class="d-flex align-items-center">
                                <span class="me-2"><i class='bx bx-bus fs-5'></i></span>
                                <select class="form-select select2" name="bus" style="width: 100%;">
                                    <option selected disabled>Select Bus</option>
                                    <option value="Bus 1">Bus 1</option>
                                    <option value="Bus 2">Bus 2</option>
                                    <option value="Bus 3">Bus 3</option>
                                    <option value="Bus 4">Bus 4</option>
                                    <option value="Bus 5">Bus 5</option>
                                </select>
                            </div>
                        </div>
                    
                        <div class="col-12 col-lg-4">
                            <label class="col-form-label fw-bold">
                                Employee <span class="text-danger me-1"></span>
                            </label>
                            <div class="d-flex align-items-center">
                                <span class="me-2"><i class='bx bx-user fs-5'></i></span>
                                <select class="form-select select2" name="employee" style="width: 100%;">
                                    <option selected disabled>Select Employee</option>
                                    <option value="Sheri">Sheri</option>
                                    <option value="Shoaib">Shoaib</option>
                                    <option value="Zahid">Zahid</option>
                                    <option value="Jawad">Jawad</option>
                                    <option value="Ahmed">Ahmed</option>
                                </select>
                            </div>
                        </div>
                    
                        <div class="col-12 col-lg-4">
                            <label class="col-form-label fw-bold">
                                Terminal <span class="text-danger me-1"></span>
                            </label>
                            <div class="d-flex align-items-center">
                                <span class="me-2"><i class='bx bx-refresh fs-5'></i></span>
                                <select class="form-select select2" name="terminal" style="width: 100%;">
                                    <option selected disabled>Select Terminal</option>
                                    <option value="Lahore Terminal">Lahore Terminal</option>
                                    <option value="Islamabad Terminal">Islamabad Terminal</option>
                                    <option value="Karachi Terminal">Karachi Terminal</option>
                                    <option value="Gujrat Terminal">Gujrat Terminal</option>
                                    <option value="Faisalabad Terminal">Faisalabad Terminal</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-4">
                            <label class="col-form-label fw-bold">
                                Route <span class="text-danger me-1"></span>
                            </label>
                            <div class="d-flex align-items-center">
                                <span class="me-2"><i class='bx bx-refresh fs-5'></i></span>
                                <select class="form-select select2" name="route" style="width: 100%;">
                                    <option selected disabled>Select Route</option>
                                    <option value="Lahore - Faisalabad">Lahore - Faisalabad</option>
                                    <option value="Islamabad - Karachi">Islamabad - Karachi</option>
                                    <option value="Karachi -Lahore">Karachi -Lahore</option>
                                    <option value="Gujrat - Faisalabad">Gujrat - Faisalabad</option>
                                    <option value="Faisalabad - Gujrawala">Faisalabad - Gujrawala</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-4">
                            <label class="col-form-label fw-bold">
                                 <span class="text-danger me-1"></span>
                            </label>
                            <div class="">
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white"><i class='bx bx-filter-alt'></i></span>
                                    <input type="submit" class="form-control btn btn-primary" value="Filter">
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</div>

<h6 class="mb-0 text-uppercase">Reports List Here</h6>
<hr>

<div class="card box-shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Sr</th>
                        <th>Bus</th>
                        <th>Employee</th>
                        <th>Terminal</th>
                        <th>Route</th>
                        <th>Fare</th>
                        <th class="d-none">Actions</th>
                    </tr>
                </thead>
                <tbody>
               
                    <tr>
                        <td>BS-01</td>
                        <td>Bus 1</td>
                        <td>Sheri</td>
                        <td>Faisalabad</td>
                        <td>Faisalabad - Lahore</td>
                        <td>1750</td>
                        
                        <td class="d-none">
                            <div class="dropdown text-center mb-2">
                                <a type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="fadeIn animated bx bx-dots-horizontal"></i>
                                </a>
                                <div class="dropdown-menu box-shadow" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item d-flex align-items-center"
                                        href="">
                                        <i class="bx bx-edit-alt me-1"></i><span>Edit</span>
                                    </a>
                                
                                
                                </div>
                            </div>
                        </td>
                    </tr>
                    
                    <tr>
                        <td>BS-02</td>
                        <td>Bus 02</td>
                        <td>Zahid</td>
                        <td>Karachi</td>
                        <td>Karachi - Islamabad</td>
                        <td>1750</td>
                        
                        <td class="d-none">
                            <div class="dropdown text-center mb-2">
                                <a type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="fadeIn animated bx bx-dots-horizontal"></i>
                                </a>
                                <div class="dropdown-menu box-shadow" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item d-flex align-items-center"
                                        href="">
                                        <i class="bx bx-edit-alt me-1"></i><span>Edit</span>
                                    </a>
                                
                                
                                </div>
                            </div>
                        </td>
                    </tr>
                    
                    <tr>
                        <td>BS-03</td>
                        <td>Bus 03</td>
                        <td>Jawad</td>
                        <td>Lahore</td>
                        <td>Lahore - Gujrat</td>
                        <td>1750</td>
                        
                        <td class="d-none">
                            <div class="dropdown text-center mb-2">
                                <a type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="fadeIn animated bx bx-dots-horizontal"></i>
                                </a>
                                <div class="dropdown-menu box-shadow" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item d-flex align-items-center"
                                        href="">
                                        <i class="bx bx-edit-alt me-1"></i><span>Edit</span>
                                    </a>
                                
                                
                                </div>
                            </div>
                        </td>
                    </tr>
                    
                    <tr>
                        <td>BS-04</td>
                        <td>Bus 04</td>
                        <td>Shoaib</td>
                        <td>Multan</td>
                        <td>Multan - Karachi</td>
                        <td>1750</td>
                        
                        <td class="d-none">
                            <div class="dropdown text-center mb-2">
                                <a type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="fadeIn animated bx bx-dots-horizontal"></i>
                                </a>
                                <div class="dropdown-menu box-shadow" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item d-flex align-items-center"
                                        href="">
                                        <i class="bx bx-edit-alt me-1"></i><span>Edit</span>
                                    </a>
                                
                                
                                </div>
                            </div>
                        </td>
                    </tr>
                    
                    <tr>
                        <td>BS-20</td>
                        <td>Bus 20</td>
                        <td>Ahmed</td>
                        <td>Gujrat</td>
                        <td>Gujrat - Wazirabad</td>
                        <td>1750</td>
                        
                        <td class="d-none">
                            <div class="dropdown text-center mb-2">
                                <a type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="fadeIn animated bx bx-dots-horizontal"></i>
                                </a>
                                <div class="dropdown-menu box-shadow" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item d-flex align-items-center"
                                        href="">
                                        <i class="bx bx-edit-alt me-1"></i><span>Edit</span>
                                    </a>
                                
                                
                                </div>
                            </div>
                        </td>
                    </tr>
            
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">Total Fare</th>
                        <th>8,750</th>
                        <th class="d-none"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script src="{{ asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.mask.min.js') }}"></script>
<script>

    $(document).ready(function(){
        $("#searchBtn").on("click", function(){
            $("#targetDiv").toggleClass("d-none").hide().fadeIn(1000);
        });
    });

    $(document).ready(function() {
        $('.table').DataTable();
    });
    
</script>
@endsection
