@extends('layouts.admin_app')
@section('content')
@section('title', 'Passenger | List')

<style scoped>
.box-shadow{
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
}
</style>

<link href="{{ asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Passengers</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard.view') }}"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Passenger List</li>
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
                        <div class="col-12 col-lg-3">
                            <label class=" col-form-label fw-bold">
                                CNIC No <span class="text-danger me-1"></span>
                            </label>
                            <div class="">
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-id-card'></i></span>
                                    <input type="text" class="form-control" name="cnic_no" id="cnic_no"
                                        placeholder="xxxxx-xxxxxxx-x" value="{{ old('cnic_no') }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-3">
                            <label class="col-form-label fw-bold">
                                Phone No <span class="text-danger me-1"></span>
                            </label>
                            <div class="">
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-phone-call'></i></span>
                                    <input type="text" class="form-control" name="phone_no" id="phone_no"
                                        placeholder="03XXXXXXXXX" value="{{ old('phone_no') }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-3">
                            <label class='form-label fw-bold'>Date: <span class="text-danger ml-1"></span></label>
                            <div class="input-group flatpickr flatpickr-date" >
                              <input type="text" class="form-control" placeholder="Select date" value="" name="date" data-input >
                              <span class="input-group-text input-group-addon" data-toggle><i class="bx bx-calendar " style="font-size: 12px;" ></i></span>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-3">
                            <label class="col-form-label fw-bold">
                                Time <span class="text-danger me-1"></span>
                            </label>
                            <div class="">
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-time'></i></span>
                                    <input type="time" class="form-control" name="time"
                                        placeholder="" value="{{ old('time') }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-3">
                            <label class="col-form-label fw-bold">
                                Age <span class="text-danger me-1">(between 1 and 100)</span>
                            </label>
                            <div class="">
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-body'></i></span>
                                    <input type="range" name="age" min="1" max="100">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-3">
                            <label class="col-form-label fw-bold">
                                B-Place <span class="text-danger me-1"></span>
                            </label>
                            <div class="">
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-hotel'></i></span>
                                    <input type="text" class="form-control" name="b_place"
                                        placeholder="" value="{{ old('b_place') }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-3">
                            <label class="col-form-label fw-bold">
                                Via <span class="text-danger me-1"></span>
                            </label>
                            <div class="d-flex align-items-center">
                                <span class="me-2"><i class='bx bx-money fs-5'></i></span>
                                <select class="form-select select2" name="via" style="width: 100%;">
                                    <option selected disabled>Select Via</option>
                                    <option value="Jazz Cash">Jazz Cash</option>
                                    <option value="Easy Paisa">Easy Paisa</option>
                                    <option value="Cash">Cash</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-3">
                            <label class="col-form-label fw-bold">
                                By <span class="text-danger me-1"></span>
                            </label>
                            <div class="d-flex align-items-center">
                                <span class="me-2"><i class='bx bx-user fs-5'></i></span>
                                <select class="form-select select2" name="by" style="width: 100%;">
                                    <option selected disabled>Select By</option>
                                    <option value="Sheri">Sheri</option>
                                    <option value="Shoaib">Shoaib</option>
                                    <option value="Zahid">Zahid</option>
                                    <option value="Jawad">Jawad</option>
                                    <option value="Ahmed">Ahmed</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-3">
                            <label class="col-form-label fw-bold">
                                Departure <span class="text-danger me-1"></span>
                            </label>
                            <div class="d-flex align-items-center">
                                <span class="me-2"><i class='bx bx-refresh fs-5'></i></span>
                                <select class="form-select select2" name="departure" style="width: 100%;">
                                    <option selected disabled>Select Departure</option>
                                    <option value="Faisalabad">Faisalabad</option>
                                    <option value="Karachi">Karachi</option>
                                    <option value="Lahore">Lahore</option>
                                    <option value="Gujrawala">Gujrawala</option>
                                    <option value="Multan">Multan</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-3">
                            <label class="col-form-label fw-bold">
                                Destination <span class="text-danger me-1"></span>
                            </label>
                            <div class="d-flex align-items-center">
                                <span class="me-2"><i class='bx bx-refresh fs-5'></i></span>
                                <select class="form-select select2" name="destination" style="width: 100%;">
                                    <option selected disabled>Select Destination</option>
                                    <option value="Lahore">Lahore</option>
                                    <option value="Islamabad">Islamabad</option>
                                    <option value="Karachi">Karachi</option>
                                    <option value="Gujrat">Gujrat</option>
                                    <option value="Faisalabad">Faisalabad</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-3">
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
                        
                        <div class="col-12 col-lg-3">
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

<h6 class="mb-0 text-uppercase">All Passengers List Here</h6>
<hr>

<div class="card box-shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Sr</th>
                        <th>Seat Name</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>B-Place</th>
                        <th>CNIC</th>
                        <th>Cell</th>
                        <th>Via</th>
                        <th>By</th>
                        <th>From</th>
                        <th>Dest</th>
                        <th>Fare</th>
                        <th class="d-none">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($booking_info as $value)
                    <tr>
                        <td>{{$value?->bus_no}}</td>
                        <td>{{$value?->total_seats}} {{$value?->passenger_name}}</td>
                        <td><span class="badge {{($value?->gender == 'male')?'bg-primary':'bg-success'}}">{{$value?->gender}}</span></td>
                        <td>{{getAge($value?->dob)}}</td>
                        <td>{{$value?->city}}</td>
                        <td>{{$value?->cnic_no}}</td>
                        <td>{{$value?->phone_no}}</td>
                        <td><span class="badge bg-danger">{{$value?->payment_type}}</span></td>
                        <td>Sheri</td>
                        <td>{{$value->seatBookings[0]->departure}}</td>
                        <td>{{$value->seatBookings[0]->destination}}</td>
                        <td>{{$value?->total_fare}}</td>
                        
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
                    @endforeach
                
                </tbody>
                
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
    
    $(document).ready(function() {
        // Phone number mask
        $('#phone_no').mask('+92 000 0000000', {
            placeholder: '+92 ___ _______'
        });

        // CNIC number mask
        $('#cnic_no').mask('00000-0000000-0', {
            placeholder: '_____-_______-_'
        });

        // Prevent entering anything except digits and allowed format
        $('#phone_no').on('keypress', function(e) {
            if (!/[0-9]/.test(String.fromCharCode(e.which))) {
                e.preventDefault();
            }
        });

        $('#cnic_no').on('keypress', function(e) {
            if (!/[0-9]/.test(String.fromCharCode(e.which))) {
                e.preventDefault();
            }
        });
    });
</script>
@endsection
