@extends('layouts.admin_app')
@section('content')
@section('title', 'Timetable | List')

<style scoped>
.box-shadow{
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
}
</style>

<link href="{{ asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">timetables</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard.view') }}"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Timetable List</li>
            </ol>
        </nav>
    </div>
</div>

<h6 class="mb-0 text-uppercase">All Timetables List Here</h6>
<hr>
<div class="row mb-2">
    <div class="col-12 col-lg-12">
        <a href="{{ route('admin.add.timetable.view') }}" class="btn btn-primary btn-sm float-end box-shadow">
            <i class="me-1 bx bx-user-plus"></i> Add Time
        </a>
    </div>
</div>
<div class="card box-shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th colspan="2">Departure & Destination </th>
                        <th colspan="2">Terminal Name</th>
                        
                        <!--<th>Actions</th>-->
                    </tr> 
                </thead>
                <tbody>
                @foreach($fare_list as  $list)
                    
                    @foreach($list->terminalStopWithFare as $key => $terminal_stop)
                    @if($terminal_stop?->routeFares->count() > 0)
                        <tr>
                        <!--if($dep == 0)-->
                            <td colspan="2" class="bg-dark text-white">{{ $list?->terminal_name }} -To- {{ $list?->to_city_name }}</td>
                            <td colspan="2" class="bg-dark text-white">{{ $terminal_stop->city_terminal_name }}</td>
                        <!--endif-->
                        <!--<td>-->
                         
                            
                        <!--</td>-->
                        <!--<td></td>-->
                        <!--<td></td>-->
                        <!--<td></td>-->
                    
                        <!--<td>-->
                    
                        <!--</td>-->
                        <tr>
                            <th class="bg-warning text-dark">From City</th>
                            <th class="bg-warning text-dark">To City</th>
                            <th class="bg-warning text-dark">Regular Price</th>
                            <th class="bg-warning text-dark">Discount Price</th>
                            <!--<th class="bg-warning text-dark">Action</th>-->
                        </tr>
                        <!--<tr>-->
                        <!--    <td> $stops?->terminal?->terminal_name }}</td>-->
                        <!--    <td> $stops?->bus_arrival_time }}</td>-->
                        <!--    <td> $stops?->bus_departure_time }}</td>-->
                        <!--    <td>-->
                        <!--        if($stops?->online_booking_status == 1)-->
                        <!--            <span class="badge bg-success">On</span>-->
                        <!--        else-->
                        <!--            <span class="badge bg-secondary">Off</span>-->
                        <!--        endif-->
                        <!--    </td>-->
                            <!--<td>-->
                            <!--    <div class="dropdown text-center mb-2">-->
                            <!--        <a type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true"-->
                            <!--            aria-expanded="false">-->
                            <!--            <i class="fadeIn animated bx bx-dots-horizontal"></i>-->
                            <!--        </a>-->
                            <!--        <div class="dropdown-menu box-shadow" aria-labelledby="dropdownMenuButton">-->
                            <!--            <a class="dropdown-item d-flex align-items-center"-->
                            <!--                href="">-->
                            <!--                <i class="bx bx-edit-alt me-1"></i><span>Add fare</span>-->
                            <!--            </a>-->
                                 
    
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--</td>-->
                        <!--</tr>-->
                        @if($key == 0)
                            <tr>
                                <td>{{ $list?->terminal_name }}</td>
                                <td>{{ $list?->to_city_name }}</td>
                                <td>{{ $list?->regular_price }}</td>
                                <td>{{$list->discount_price}}</td>
                                <!--<td></td>-->
                            </tr>
                        @endif
                        @foreach($terminal_stop?->routeFares as $stop_fare)
                            <tr>
                                <td>{{ $stop_fare?->from }}</td>
                                <td>{{ $stop_fare?->to }}</td>
                                <td>{{ $stop_fare?->regular_price }}</td>
                                <td>{{$stop_fare->discount_price}}</td>
                                <!--<td></td>-->
                            </tr>
                        @endforeach
                        
                    </tr>
                    @endif
                    @endforeach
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
