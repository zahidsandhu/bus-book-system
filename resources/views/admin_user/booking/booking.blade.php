@extends('layouts.admin_user_app')
@section('content')
@section('title', 'Create | Booking')
@php
$session = session('user_auth');
@endphp
<style scoped>
    /* Seat base styles */
    .seat {
        width: 32px;
        height: 28px;
        margin: 1px;
        border: 1px solid #ccc;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 11px;
        font-weight: 500;
        transition: all 0.2s ease;
        position: relative;
    }

    /* Seat status styles */
    .seat.available {
        background-color: #ffffff;
        border-color: #999;
        color: #333;
    }

    .seat.hold {
        background-color: #5c636a;
        border-color: #5c636a;
        color: white;
    }

    .seat.booked {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
        cursor: not-allowed;
    }

    .seat.maleSelected {
        background-color: #0dcaf0;
        border-color: #0dcaf0;
        color: #fff;
    }

    .seat.femaleSelected {
        background-color: #e83e8c;
        border-color: #e83e8c;
        color: #fff;
    }

    /* Processing state with animation */
    .seat.processing {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #212529;
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0.6;
        }

        100% {
            opacity: 1;
        }
    }

    /* Hover effects */
    .seat:hover:not(.booked):not(.processing) {
        transform: scale(1.05);
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
    }

    /* Accessibility focus styles */
    .seat:focus {
        outline: 2px solid #0d6efd;
        outline-offset: 2px;
    }

    .seat-grid {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .seat-row {
        display: flex;
        justify-content: center;
        gap: 2px;
        margin-bottom: 2px;
    }

    .seat-row .left-seats {
        display: flex;
        gap: 2px;
    }

    .seat-row .right-seats {
        display: flex;
        gap: 2px;
        margin-left: 20px;
    }

    .passenger-table {
        font-size: 11px;
    }

    .passenger-table th,
    .passenger-table td {
        padding: 4px 6px;
        vertical-align: middle;
    }

    .status-badge {
        font-size: 9px;
        padding: 2px 6px;
        border-radius: 10px;
    }

    .booking-header {
        background-color: #e9ecef;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 8px;
        margin-bottom: 15px;
    }

    .booking-form .form-control,
    .booking-form .form-select {
        font-size: 13px;
        padding: 4px 8px;
        height: 32px;
    }

    .booking-form .form-label {
        font-size: 12px;
        font-weight: 500;
        margin-bottom: 2px;
    }

    .action-buttons .btn {
        font-size: 12px;
        padding: 4px 12px;
        margin-right: 5px;
        margin-bottom: 5px;
        cursor: none !important;
    }

    .driver-host-section {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #dee2e6;
    }

    .summary-section {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 10px;
        margin-top: 15px;
    }

    .summary-section h6 {
        font-size: 13px;
        margin-bottom: 8px;
    }

    .summary-buttons .btn {
        font-size: 11px;
        padding: 3px 8px;
        margin-right: 3px;
    }

    .fare-form {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 20px;
        max-width: 500px;
        margin: 20px auto;
    }

    .row-input {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 6px;
    }

    .seat-info {
        background-color: #e9ecef;
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 8px;
        font-size: 12px;
        text-align: center;
        margin: 8px 0;
    }

    .disabled {
        pointer-events: none;
    }

    #loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        z-index: 9999;
    }

    #loader img {
        margin-top: 30vh;
    }

    .box-shadow {
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    }

    .loading-img {
        width: 200px;
        height: auto;
    }
 .ticket {
  width: 80mm; /* receipt printer width */
  padding: 10px;
  border: 1px dashed #000;
  margin: 0 auto;
  font-family: Arial, sans-serif;
  background: #fff;
  text-align: left;
}

    .ticket h2 {
      text-align: center;
      margin-bottom: 5px;
    }
    
    .ticket h3 {
      margin-top: 10px;
      margin-bottom: 5px;
      font-size: 14px;
      border-bottom: 1px solid #ccc;
      padding-bottom: 3px;
    }
    
    .ticket p {
      margin: 3px 0;
      font-size: 13px;
    }
    
    .ticket table {
      font-size: 12px;
      border-collapse: collapse;
    }
    
    @media print {
      body * {
        visibility: hidden;
      }
      #ticketContainer, #ticketContainer * {
        visibility: visible;
      }
      #ticketContainer {
        position: absolute;
        left: 0;
        top: 0;
      }
    }

</style>



<script src="https://cdn.ably.com/lib/ably.min-1.js"></script>

<div id="loader" style="display: none;">
    <img class="loading-img" src="{{ asset('assets/loader.gif') }}" alt="Loading...">
</div>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Booking</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Create Booking</li>
            </ol>
        </nav>
    </div>
</div>

<!--<div class="row">-->
<!--    <div class="card box-shadow">-->
<!--        <div class="card-body p-4">-->

<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<div class="container-fluid p-3">
    <div class="row">
        <!-- Left Section - col-lg-7 -->
        <div class="col-lg-7">
            <!-- Booking Terminal Header -->
            <div class="booking-header">
                <form id="check_seat_form">
                    @csrf
                    <div class="row booking-form">

                        <div class="col-md-4 mb-2">
                            <label class="form-label fw-bold">Booking terminal</label>
                            <!--<select class="form-select form-select-sm" >-->
                            <!--        <option value="$val?->id}}">$val?->city_terminal_name}}</option>-->

                            <!--</select>-->
                            <!--onchange="routeSelected()"-->
                            <input type="text" class="form-control form-control-sm "
                                value="{{ $terminal_data?->city_terminal_name }}" id="city_terminal" readonly>
                            <input type="hidden" class="form-control form-control-sm "
                                value="{{ $terminal_data?->id }}" id="city_terminal_id">
                            <div id="error_city_terminal"></div>
                        </div>

                        <div class="col-md-4 mb-2">
                            <label class="form-label fw-bold">Bus Num.</label>

                            <select class="form-select form-select-sm" name="bus_no" id="bus_no">
                                <option value="0000">0000</option>
                                @foreach ($bus_list as $value)
                                    <optgroup label="{{ $value?->bus_name }}">
                                        <option value="{{ $value?->id }}">{{ $value?->bus_no }}</option>
                                    </optgroup>
                                @endforeach
                            </select>

                        </div>

                        <div class="col-md-4 mb-2">
                            <label class='form-label fw-bold'>Date: <span class="text-danger ml-1">*</span></label>
                            <div class=" input-group flatpickr flatpickr-date">
                                <!--onchange="routeSelected()"-->
                                <input type="text" id="travel_date" class="form-control calculate"
                                    placeholder="Select date" value="{{ date('Y-m-d') }}" name="travel_date"
                                    >
                                <span class="input-group-text input-group-addon" data-toggle><i class="bx bx-calendar "
                                        style="font-size: 12px;"></i></span>
                            </div>
                            <div id="error_travel_date"></div>
                        </div>


                        <div class="col-md-4 mb-2">
                            <label class="form-label fw-bold">Service Time </label>
                            <!--old id is terminal_name-->
                            <select class="form-select form-select-sm" name="timetable_id" id="timetable_id"
                                 onchange="routeSelected()">
                                <option selected disabled value="">Select Route</option>
                                @foreach ($time_data as $terminal_val)
                                    @foreach ($terminal_val->timetablesAccordingUser as $timetable_value)
                                        @php
                                            $formattedTime = Carbon\Carbon::createFromFormat(
                                                'H:i:s',
                                                $timetable_value?->bus_departure_time,
                                            )->format('h:i A');
                                            $per_seat_fare = $terminal_val->regular_price ?? 0;
                                        @endphp
                                        <option value="{{ $timetable_value->id }}"
                                            data-per_seat_fare="{{ $per_seat_fare }}"
                                            data-times="{{ $timetable_value?->bus_departure_time }}" 
                                             data-arrival="{{ $timetable_value?->bus_arrival_time }}" >
                                            {{ $formattedTime }}</option>
                                        <!-- <optgroup label="{{ $formattedTime }}">
                                        <option value="{{ $timetable_value->id }}" data-per_seat_fare="{{ $per_seat_fare }}"  data-times="{{ $timetable_value?->bus_departure_time }}">{{ $terminal_val?->terminal_name }}</option>
                                    </optgroup> -->
                                    @endforeach
                                @endforeach
                            </select>
                            <div id="error_timetable_id"></div>
                        </div>

                        <div class="col-md-4 mb-2">
                            <label class="form-label fw-bold">From</label>
                            <!--old id is terminal_name-->
                            <select class="form-select form-select-sm" name="from_terminal" id="from_terminal">
                                <option selected disabled value="">Select Route</option>
                                @foreach ($time_table as $key => $value)
                                 @if($key == 0)
                                    @php
                                        $departure_time = Carbon\Carbon::createFromFormat(
                                            'H:i:s',
                                            $value?->bus_departure_time,
                                        )->format('h:i A');

                                    @endphp
                                
                                    <option data-terminal_stop_id="{{ $value->terminal_stop_id }}"
                                        data-terminal_id="{{ $value->terminal_id }}"
                                        data-departure_time="{{ $value?->bus_departure_time }}"
                                        data-from_departure="{{ $value->terminal->terminal_name }}"
                                        value="{{$value->terminal->terminal_name }}">{{ $value->terminal->terminal_name }} 
                                    </option>
                                  @endif
                                @endforeach
                                {{-- foreach ($time_data as $terminal_val)
                                    @foreach ($terminal_val->timetablesAccordingUser as $timetable_value)
                                        @php
                                            $formattedTime = Carbon\Carbon::createFromFormat(
                                                'H:i:s',
                                                $timetable_value?->bus_departure_time,
                                            )->format('h:i A');
                                            $per_seat_fare = $terminal_val->regular_price ?? 0;
                                        @endphp

                                        <optgroup>
                                            <option value="{{ $terminal_val?->terminal_name }}"
                                                data-per_seat_fare="{{ $per_seat_fare }}"
                                                data-times="{{ $timetable_value?->bus_departure_time }}">
                                                {{ $terminal_val?->terminal_name }}</option>
                                        </optgroup>
                                        @foreach ($timetable_value->stopTimetable as $stop_value)
                                            @php
                                                $formattedTime = Carbon\Carbon::createFromFormat(
                                                    'H:i:s',
                                                    $stop_value?->stop_bus_departure_time,
                                                )->format('h:i A');
                                                $per_seat_fare = $terminal_val->regular_price ?? 0;
                                            @endphp
                                            <optgroup>
                                                <option value="{{ $stop_value?->stop_name }}"
                                                    data-per_seat_fare="{{ $per_seat_fare }}"
                                                    data-times="{{ $stop_value?->stop_bus_departure_time }}">
                                                    {{ $stop_value?->stop_name }}</option>
                                            </optgroup>
                                        @endforeach
                                    @endforeach
                                endforeach --}}
                            </select>
                            <div id="error_timetable_id"></div>
                        </div>

                        <div class="col-md-4 mb-2">
                            <label class="form-label fw-bold">To</label>
                            <!--old id is terminal_name-->
                            <select class="form-select form-select-sm" name="to_terminal" id="to_terminal" onchange="routeSelected()">
                                <option selected disabled value="">Select Route</option>
                                @foreach ($time_table as $value)
                                    @foreach ($value->stopTimetable as $stop_time)
                                    @php
                                         $fare = collect(session('route_fear'))->where('to',$stop_time->stop_name)->first();
                                        
                                    @endphp
                                        <option class="d-none hide_all_stop hide_show_stop_{{ $value?->id }}"
                                            data-stop_depearture="{{ $stop_time->stop_bus_departure_time }}"
                                            data-stop_price="{{$fare?->regular_price}}"
                                            value="{{ $stop_time?->stop_name }}">{{ $stop_time?->stop_name }} </option>
                                    @endforeach
                                @endforeach
                                <!-- {{ $value?->id }} -->
                                <option class="d-none hide_last_stop" data-stop_price="{{$time_data[0]->regular_price}}" value="{{ $terminal_data?->terminal?->to_city_name }}">
                                    {{ $terminal_data?->terminal?->to_city_name }} </option>

                                {{-- foreach ($time_data as $terminal_val)
                                    @foreach ($terminal_val->timetablesAccordingUser as $timetable_value)
                                        @foreach ($timetable_value->stopTimetable as $stop_value)
                                            @php
                                                $formattedTime = Carbon\Carbon::createFromFormat(
                                                    'H:i:s',
                                                    $stop_value?->stop_bus_departure_time,
                                                )->format('h:i A');
                                                $per_seat_fare = $terminal_val->regular_price ?? 0;
                                            @endphp
                                            <option value="{{ $stop_value?->stop_name }}">
                                                {{ $stop_value?->stop_name }}</option>
                                        @endforeach


                                        <option value="{{ $terminal_val?->to_city_name }}">
                                            {{ $terminal_val?->to_city_name }}</option>
                                    @endforeach
                                endforeach --}}
                            </select>
                            <div id="error_timetable_id"></div>
                        </div>
                        <script>
                            // $(document).ready(function(){
                            //     $('#timetable_id').on('change',function(){


                            //         // SeatsCalculation();
                            //     });

                            // });
                        </script>

                        <div class="col-md-4 mb-2">
                            <label class="form-label fw-bold">Arrival Time</label>
                            <!--old id is dep_time-->
                            <input type="time" class="form-control form-control-sm " 
                                id="arrival_time">
                            <div id="error_travel_time"></div>
                        </div>
                        <div class="col-md-4 mb-2 d-none">
                            <label class="form-label fw-bold">Time</label>
                            <!--old id is dep_time-->
                            <input type="time" class="form-control form-control-sm " name="travel_time"
                                id="travel_time">
                             
                        </div>
                    

                    <div class="row booking-form">
                        <div class="col-md-12 mt-2 mb-2">
                            <button id="check_seat_btn"  class="btn btn-primary btn-sm" onclick="findAvailableSeats()"
                                type="button">Check Seat</button>

                        </div>
                    </div>
                </div>
                    <script>
                        function findAvailableSeats() {
                            // Collect form data with the selected seat
                            let formdata = collectAllInputs();
                            
                            if (formdata === false) {
                                return false;
                            }
                            console.log("formdata", formdata);
                            localStorage.setItem("addFormtData", JSON.stringify(formdata));  
                             
                            // console.log("from_terminal value:", $('#from_terminal').val());
                            // console.log("to_terminal value:", $('#to_terminal').val());
                            // console.log("city_terminal value:", $('#city_terminal').val());
                            
                            formdata._token = '{{ csrf_token() }}';
                            // Show loading indicator
                            $('#create_button').prop('disabled', true).text('Checking...');

                            $.ajax({
                                url: "{{ route('admin_user.check.available.seats') }}",
                                type: "POST",
                                data: formdata,
                                success: function(response) {
                                    // console.log('check function');
                                    
                                    $("#addBus").attr('disabled', false);
                                    if (response.status === 'success') {
                                        
                                       let check = response.booking_info_list.length;
                                        if (check > 0) {
                                            let booking_info_list = response.booking_info_list;
                                            let $tbody = $("#passengerTableBody");
                                            $tbody.empty();
                                        
                                            if (booking_info_list.length > 0) {
                                                let counter = 1;
                                                booking_info_list.forEach(function (booking) {
                                                    booking.seat_bookings.forEach(function (seat) {
                                        
                                                        // ⛔️ skip rows where seat_status = 0
                                                        if (seat.seat_status == 0) {
                                                            return; // continue to next seat
                                                        }
                                        
                                                        // status badge
                                                        let statusBadge = "";
                                                        if (booking.payment_type === 'cash') {
                                                            statusBadge = '<span class="status-badge bg-success text-white">Cash</span>';
                                                        } else if (booking.payment_type === 'phone') {
                                                            statusBadge = '<span class="status-badge bg-warning text-dark">Phone</span>';
                                                        }
                                        
                                                        // seat coloring
                                                        if(seat.seat_status == 0){
                                                            seatColor(seat.seat_number)
                                                        }else if(seat.seat_status == 1){
                                                            seatColor(seat.seat_number, 'hold')
                                                        }else if(seat.seat_status == 2){
                                                         seatColor(seat.seat_number, booking.gender)   
                                                        }
                                        
                                                        // action button
                                                        let actionBtn = `
                                                            <button class="btn btn-sm btn-outline-primary update-btn"
                                                                data-booking-id="${booking.id}"
                                                                data-seat-id="${seat.id}"
                                                                data-psngr="${booking.passenger_name}"
                                                                data-seat-status="${seat.seat_status}"
                                                                data-pay-status="${booking.payment_type}">
                                                                Edit
                                                            </button>
                                                        `;
                                        
                                                        // row
                                                        let row = `
                                                            <tr>
                                                                <td>${seat.seat_number}</td>
                                                                <td>${statusBadge}</td>
                                                                <td>${seat.departure} - ${seat.destination}</td>
                                                                <td>${booking.passenger_name}</td>
                                                                <td>${actionBtn}</td>
                                                            </tr>
                                                        `;
                                                        $tbody.append(row);
                                                        counter++;
                                                    });
                                                }); 
                                            } else {
                                                $tbody.append('<tr><td colspan="5" class="text-center text-muted">No bookings found</td></tr>');
                                            }
                                        }
                                    
                                    
                                                                        
                                        // Update seat colors based on database status
                                        response.data.all_seats.forEach(function(seat) {
                                            if(seat.seat_status == 1){
                                                seatColor(seat.seat_number , 'hold');
                                                // console.log(seat.seat_number);
                                            }
                                        });
                                        $("#passengerCount").text(response.data.booked_seats)
                                        // Show success message with seat availability info
                                        showNotification(
                                            `Seat check completed! Available: ${response.data.available_count}, Booked: ${response.data.booked_seats}`,
                                            'success'
                                        );

                                        // Show the seat selection area
                                        $('div[id^="hidden_div_"]').show();
                                    } else {
                                        showNotification(response.message || 'Error checking seat availability', 'error');
                                    }
                                },
                                error: function(xhr) {
                                    console.error("Error:", xhr.responseText);
                                    let errorMessage = 'An error occurred while checking seats';
                                    if (xhr.responseJSON && xhr.responseJSON.message) {
                                        errorMessage = xhr.responseJSON.message;
                                    }
                                    showNotification(errorMessage, 'error');
                                },
                                complete: function() {
                                    // Re-enable button
                                    $('#create_button').prop('disabled', false).text('Check Seat');
                                }
                            });
                        }

                        // Helper function to show notifications
                        function showNotification(message, type) {
                            // You can implement your own notification system here
                            // For now, using alert as a simple solution
                            alert(message);

                            // If you have a toast notification system, use it instead:
                            // toastr[type](message);
                        }

                            // Open modal on Update button click
                            $(document).on("click", ".update-btn", function () {
                                let bookingId = $(this).data("booking-id");
                                let seatId = $(this).data("seat-id");
                                let passenger = $(this).data("psngr");
                                let seat_status = $(this).data("seat-status");
                                let status = $(this).data("pay-status");

                                $("#booking_id").val(bookingId);
                                $("#seat_id").val(seatId);
                                $("#psngr").val(passenger);
                                $("#booking_status").val(seat_status);
                                $("#pay_status").val(status);

                                $("#updateStatusModal").modal("show");
                                
                            });

                            // Handle form submit
                            // $("#updateStatusForm").submit(function (e) {
                            //     e.preventDefault();
                            $(document).on("click", "#updateStatus", function () {

                                let formData = {
                                    booking_id: $("#booking_id").val(),
                                    seat_id: $("#seat_id").val(),
                                    seat_status: $("#booking_status").val(),
                                    status: $("#pay_status").val(),
                                    _token: "{{ csrf_token() }}" // Laravel CSRF
                                };

                                $.ajax({
                                    url: "{{ route('admin_user.update.seat.status') }}", // Your Laravel route
                                    type: "POST",
                                    data: formData,
                                    success: function (res) {
                                        // console.log(res);
                                        // return false;
                                        alert("Status updated successfully!");
                                        $("#updateStatusModal").modal("hide");
                                        // location.reload(); // refresh table
                                    },
                                    error: function (xhr) {
                                        console.error(xhr.responseText);
                                    }
                                });
                            });
                      

                    </script>
                </form>

               
                <form id="passenger_info_form">
                    <div id="hidden_div_1" class="d-none"> <!--hidden div start-->
                        <div class="row booking-form">
                            <div class="col-md-4 mb-2">
                                <label class="form-label fw-bold">Booked By</label>
                                <input type="text" value="{{session('user_auth')->username}}" class="form-control form-control-sm" name="booked_by"
                                    id="booked_by">
                            </div>

                            <div class="col-md-4 mb-2">
                                <label class="form-label fw-bold">CNIC No</label>
                                <input type="text" class="form-control form-control-sm" id="cnic_no"
                                    name="cnic_no">
                                <div id="error_cnic_no" class="text-danger"></div>
                            </div>

                            <div class="col-md-4 mb-2">
                                <label class="form-label fw-bold">Passenger Name</label>
                                <input type="text" class="form-control form-control-sm" name="passenger_name"
                                    id="passenger_name">
                                    <div id="error_passenger_name" class="text-danger"></div>
                            </div>

                            <div class="col-md-4 mb-2">
                                <label class="form-label fw-bold">Phone No</label>
                                <input type="text" class="form-control form-control-sm" name="phone_no"
                                    id="phone_no">
                            </div>

                            <div class="col-md-4 mb-2">
                                <label class="form-label fw-bold">Date of Birth</label>
                                <div class="input-group flatpickr flatpickr-date">
                                    <input type="text" id="date2" class="form-control calculate"
                                        placeholder="Select date" value="" name="dob" data-input>
                                    <span class="input-group-text input-group-addon" data-toggle><i
                                            class="bx bx-calendar " style="font-size: 12px;"></i></span>
                                </div>

                            </div>

                            <div class="col-md-4 mb-2">
                                <label class="form-label fw-bold">City</label>
                                <input type="text" class="form-control form-control-sm" name="city">
                            </div>

                            <div class="col-sm-12 d-flex align-items-center">
                                <div class="form-check me-2">
                                    <input class="form-check-input" type="radio" checked name="gender"
                                        value="male" id="male" style="border: 1px solid black;">
                                    <label class="form-check-label" for="male">Male <i
                                            class="bx bx-male"></i></label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" value="female"
                                        id="female" style="border: 1px solid black;">
                                    <label class="form-check-label" for="female">Female <i
                                            class="bx bx-female"></i></label>
                                </div>
                            </div>

                            <div class="row fare-form">

                                <div class="row-input">
                                    <label class="form-label" for="farePerSeat" style="width:110px;">Fare Per
                                        Seat:</label>
                                    <input type="text" class="form-control form-control-sm" name="fare_per_seat"
                                        id="farePerSeat" min='0'>
                                </div>
                                <script>
                                    $(document).ready(function() {
                                        $('#farePerSeat').on('input', function() {
                                            // Replace anything that's not a digit
                                            this.value = this.value.replace(/[^0-9]/g, '');
                                        });
                                    });
                                </script>
                                <div class="row-input">
                                    <label class="form-label" for="Seat" style="width:227px;">Total Fare:</label>

                                    <input type="number" class="form-control form-control-sm d-flex" readonly
                                        name="seat" id="total_slected_seats" value="0" min='1'>
                                    <input type="text" class="form-control form-control-sm d-flex " readonly
                                        id="total_slected_fare" name="total_fare" value="0">
                                    <!--</div>-->
                                </div>

                                <div class="row-input">
                                    <label class="form-label" for="cashRec" style="width:110px;">Cash Rec:</label>
                                    <input type="text" class="form-control form-control-sm" name="cash_receive"
                                        id="cashRec" value="0">
                                    <script>
                                        $(document).ready(function() {
                                            $('#cashRec').on('input', function() {
                                                // Replace anything that's not a digit
                                                this.value = this.value.replace(/[^0-9]/g, '');
                                            });
                                        });
                                    </script>
                                </div>

                                <div class="row-input">
                                    <label class="form-label" for="changeOver" style="width:110px;">Change
                                        Over:</label>
                                    <input type="text" class="form-control form-control-sm" readonly
                                        name="change_over" id="changeOver" value="0">
                                </div>
                                <div class="col-sm-12 d-flex align-items-center">
                                <div class="form-check me-2">
                                    <input class="form-check-input" type="radio" checked name="payment_type"
                                        value="cash" id="cash" style="border: 1px solid black;">
                                    <label class="form-check-label" for="cash">Cash 
                                        <!-- <i class="bx bx-money"></i> -->
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" onchange="paymentType()" name="payment_type" value="phone"
                                        id="phone" style="border: 1px solid black;">
                                    <label class="form-check-label" for="phone"> Phone 
                                        <!-- <i class="bx bx-mobile"></i> -->
                                    </label>
                                </div>
                            </div>

                                <div class="seat-info">
                                    <input type="hidden" name="selected_seats" id="selected_seats" value="" >
                                    <span class="fw-bold">Seat:</span><span id="seat_nums" class="seat_no" seat_count="0"> </span>
                                    <br>
                                    <span class="fw-bold ">Total Fare: </span> <span class="fare" id="totalFareText">00</span>
                                </div>

                                <div class="row-input">
                                    <label class="form-label" for="hotal_i_status">Hoteleye :</label>
                                    <input type="checkbox" class=" form-control-sm" name="hotal_i_status"
                                        id="hotal_i_status" value="1">
                                </div>

                            </div>
                        </div>
                         <div id="ticketContainer" class="d-none" ></div>
                        <div class="row booking-form">
                            <div class="col-md-6"></div>
                            <div class="col-md-6 mt-2 mb-2">
                            <button id="save_passenger_btn" class="btn btn-success "  
                            type="button">Save</button>
                            <button id="ticketPrint" style="display:none" class="btn btn-primary btn-sm float-end print-btn" onclick="window.print()">
                                <i class="bx bx-printer me-1"></i>Ticket Print</button>
                             <!--<button id="printBtn">Print Ticket</button> -->
                            <!--$("#addBus").modal("show");-->
                            <!-- <a href="{{ route('admin.ticket.receipt.view') }}" class="btn btn-outline-primary" >Save & Print</a> -->
                            </div>
                                    </div>
                    </div> <!--hidden div end-->
                </form>

                  <script>
                     function paymentType(){
                        $('#cashRec').val(0)
                        $('#changeOver').val(0)
                     }
                     
                   function showForPrint() {
                    document.getElementById('ticketContainer').classList.remove('d-none');
                    // agar zaroorat ho to .classList.add('d-print-block') bhi kar sakte hain
                  }
                  function hideAfterPrint() {
                    document.getElementById('ticketContainer').classList.add('d-none');
                  }
                
                  window.onbeforeprint = showForPrint;
                  window.onafterprint = hideAfterPrint;
                
                  // kuch browsers me call karna pad sakta hai:
                  // window.print();
                     


                    (function () {
                        const bookingSubmitUrl = "{{ route('admin_user.confirm.holding.seats') }}";

                        function buildPayload() {
                            const payload = {};
                            $('#passenger_info_form').serializeArray().forEach(function (item) {
                                payload[item.name] = item.value;
                            });
                            if (typeof collectAllInputs === 'function') {
                                const trip = collectAllInputs();
                                if (trip === false) return null;
                                Object.assign(payload, trip);
                            }
                            return payload;
                        }

                        function handleSubmit(e) {
                            if (e) e.preventDefault();
                            
                            if($('#changeOver').val() < 0){
                                alert("Change Over field is required")
                                return false;
                            }
                            
                            
                            const payload = buildPayload();
                            if (!payload) return false;

                            const required = ['cnic_no', 'passenger_name'];
                            for (let i = 0; i < required.length; i++) {
                                const f = required[i];
                                if (!payload[f] || String(payload[f]).trim() === '') {
                                    $('#error_cnic_no').text("This field is required")
                                    $('#error_passenger_name').text("This field is required")
                                    
                                    showNotification((f.replace('_', ' ') + ' is required'), 'warning');
                                    return false;
                                }
                            }

                            const $btn = $('#save_passenger_btn');
                            if ($btn.length) $btn.prop('disabled', true).text('Saving...');

                            payload._token = '{{ csrf_token() }}';

                            $.post(bookingSubmitUrl, payload)
                                .done(function (resp) {
                                    $('#cnic_no').val('');
                                    $('#phone_no').val('');
                                    $('#passenger_name').val('');
                                    $('#selected_seats').val('');
                                    $('#seat_nums').text('');
                                    addSeat(0);
                                   
                                    console.log('Passenger save response:', resp);
                                    if (resp.status == "success") {
                                        let booking = resp.data.booking_info;
                                        let seats = resp.data.seat_bookings;
                                       
                                        // Build Passenger Info
                                        let passengerInfo = `
                                            <h2>🚌 Bus Ticket</h2>
                                            <hr>
                                            <h3>Passenger Information</h3>
                                            <p><strong>Name:</strong> ${booking.passenger_name}</p>
                                            <p><strong>CNIC:</strong> ${booking.cnic_no}</p>
                                            <p><strong>Phone:</strong> ${booking.phone_no}</p>
                                            <p><strong>DOB:</strong> ${booking.dob}</p>
                                            <p><strong>Gender:</strong> ${booking.gender}</p>
                                        `;

                                        // Build Booking Info
                                        let bookingInfo = `
                                            <h3>Booking Details</h3>
                                            <p><strong>Total Seats:</strong> ${booking.total_seats}</p>
                                            <p><strong>Fare per Seat:</strong> Rs. ${booking.fare_per_seat}</p>
                                            <p><strong>Total Fare:</strong> Rs. ${booking.total_fare}</p>
                                            <p><strong>Payment Type:</strong> ${booking.payment_type}</p>
                                        `;

                                        // Build Seat Info Table
                                        let seatRows = "";
                                        seats.forEach(seat => {
                                            seatRows += `
                                                <tr>
                                                    <td>${seat.seat_number}</td>
                                                    <td>${seat.departure} ${'to'} ${seat.destination}</td>
                                                     
                                                    <td>${seat.travel_date.split("T")[0]}</td>
                                                    <td>${seat.travel_time}</td>
                                                    <td>${seat.city_terminal}</td>
                                                </tr>
                                            `;
                                             
                                             seatColor(seat.seat_number, booking.gender)
                                        
                                        });

                                        let seatInfo = `
                                            <h3>Seat Information</h3>
                                            <table border="1" cellpadding="6" cellspacing="0" width="100%">
                                            <thead>
                                                <tr>
                                                <th>Seat#</th>
                                                <th>Travel</th>
                                                 
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Terminal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${seatRows}
                                            </tbody>
                                            </table>
                                             <div class="arabic-text">
                                            گاڑی روانگی ٹائم سے 15 منٹ پہلے تشریف لائیں شکریہ
                                            </div>
                                            <p style="margin-top:15px;">Thank you for traveling with us!</p>
                                        `;

                                        // Put everything inside ticket container
                                        $("#ticketContainer").html(`<div class="ticket">${passengerInfo + bookingInfo + seatInfo}</div>`);
                                        $("#ticketPrint").show();

                                    }
                                
                                    showNotification('Passenger info submitted successfully.', 'success');
                                })
                                .fail(function (xhr) {
                                    let msg = 'Failed to submit passenger info';
                                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                                    console.error('Passenger save error:', xhr);
                                    showNotification(msg, 'error');
                                })
                                .always(function () {
                                    if ($btn.length) $btn.prop('disabled', false).text('Save');
                                });

                            return false;
                        }

                        $(document).on('submit', '#passenger_info_form', handleSubmit);
                        $(document).on('click', '#save_passenger_btn', handleSubmit);
                    })();


                </script>


            </div>

            <div> <!--hidden div start old id hidden_div_2-->
            <div class="row booking-form">
                <div class="col-md-12 mt-2 mb-2">
                    <button id="" class="btn btn-primary btn-sm" onclick="ShowOtherArea()"
                        type="button">Create</button>
                    <!--<button id="save_passenger_btn" class="btn btn-success btn-sm"  -->
                    <!--    type="button">Save</button>-->
                </div>
            </div>
                <!-- Seat Selection Area -->
                <div class="text-center">
                    <label class="form-label fw-bold">Select the seats:</label>

                    <div class="seat-grid mt-2">
                        @php
                            // Configuration for seat layout
                            $totalRows = 11;
                            $seatsPerRow = 4;
                            $totalSeats = $totalRows * $seatsPerRow;
                            $seatClass = 'available'; // Default class

                            // Get existing seat bookings if any route data is available
                            $existingBookings = collect();
                            if (isset($time_data) && $time_data->isNotEmpty()) {
                                // This would need to be populated with actual booking data
                                // For now, we'll rely on JavaScript to update seat colors
                            }
                        @endphp

                        @for ($row = 1; $row <= $totalRows; $row++)
                            <!-- Row {{ $row }} -->
                            <div class="seat-row">
                                <div class="left-seats">
                                    @php
                                        // Calculate seat numbers for left side (back to front)
                                        $leftSeat1 = $row * $seatsPerRow;
                                        $leftSeat2 = $row * $seatsPerRow - 1;
                                    @endphp
                                    <div class="seat {{ $seatClass }}" id="seat_id_{{ $leftSeat1 }}"
                                        onclick="checkSeatExist({{ $leftSeat1 }})"
                                        data-seat="{{ $leftSeat1 }}" data-row="{{ $row }}"
                                        data-position="left-back">{{ $leftSeat1 }}</div>
                                    <div class="seat {{ $seatClass }}" id="seat_id_{{ $leftSeat2 }}"
                                        onclick="checkSeatExist({{ $leftSeat2 }})"
                                        data-seat="{{ $leftSeat2 }}" data-row="{{ $row }}"
                                        data-position="left-front">{{ $leftSeat2 }}</div>
                                </div>
                                <div class="right-seats">
                                    @php
                                        // Calculate seat numbers for right side (back to front)
                                        $rightSeat1 = $row * $seatsPerRow - 2;
                                        $rightSeat2 = $row * $seatsPerRow - 3;
                                    @endphp
                                    <div class="seat {{ $seatClass }}" id="seat_id_{{ $rightSeat1 }}"
                                        onclick="checkSeatExist({{ $rightSeat1 }})"
                                        data-seat="{{ $rightSeat1 }}" data-row="{{ $row }}"
                                        data-position="right-back">{{ $rightSeat1 }}</div>
                                    <div class="seat {{ $seatClass }}" id="seat_id_{{ $rightSeat2 }}"
                                        onclick="checkSeatExist({{ $rightSeat2 }})"
                                        data-seat="{{ $rightSeat2 }}" data-row="{{ $row }}"
                                        data-position="right-front">{{ $rightSeat2 }}</div>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons mt-3 text-center">
                    <button class="btn" style="background-color: #0dcaf0; color: #fff;">Male</button>
                    <button class="btn" style="background-color: #e83e8c; color:#fff;">Female</button>
                    <button class="btn btn-outline-secondary">Available</button>
                    <button class="btn btn-secondary">Hold</button>
                    <button class="btn" style="background-color: #dc3545; color:#fff;">Booked</button>
                </div>
                <!-- Driver and Host Section -->
                <!--<div class="driver-host-section">-->
                <!--    <div class="row booking-form">-->

                <!--        <div class="col-md-6">-->
                <!--            <label class="form-label fw-bold">Driver Name</label>-->
                <!--            <div class="input-group input-group-sm">-->
                <!--                <input type="text" class="form-control" name="dirver_name" placeholder="Enter driver name">-->
                <!--            </div>-->
                <!--        </div>-->

                <!--        <div class="col-md-6">-->
                <!--            <label class="form-label fw-bold">Hosts Name</label>-->
                <!--            <input type="text" class="form-control form-control-sm" name="hosts_name" placeholder="Enter host name">-->
                <!--        </div>-->

                <!--    </div>-->
                <!--</div>-->

            </div> <!--hidden div end-->

            <!-- <div class="row booking-form">
                <div class="col-md-12 mt-2 mb-2">
                    <button id="create_button" class="btn btn-primary btn-sm" onclick="ShowOtherArea()"
                        type="button">Create</button>
                    <button id="save_button" class="btn btn-success btn-sm d-none" onclick="hideOtherArea()"
                        type="button">Save</button>
                </div>
            </div> -->


        </div>

        <!-- Right Section - col-lg-5 -->
        <div class="col-lg-5">
            <!-- Passenger List -->
             <!-- Update Status Modal -->
            <div class="modal fade" id="updateStatusModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Passenger Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="updateStatusForm" name="updateStatusForm">
                    <input type="hidden" id="booking_id" name="booking_id">
                    <input type="hidden" id="seat_id" name="seat_id">

                    <div class="mb-3">
                        <label for="psngr" class="form-label">Passenger</label>
                        <input type="text" class="form-control" id="psngr" name="psngr" >
                    </div>

                    <div class="mb-3">
                        <label for="booking_status" class="form-label">Seat Booking Status</label>
                        <select id="booking_status" class="form-control" name="booking_status">
                            <option value="3">Cancel</option>
                            <option value="1">Hold</option>
                            <option value="2">Confirm</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="pay_status" class="form-label">Status</label>
                        <select id="pay_status" class="form-control" name="pay_status">
                        <option value="cash">Cash</option>
                        <option value="phone">Phone</option>
                        <!-- <option value="2">Jazz Cash</option> -->
                        </select>
                    </div>

                    <button id="updateStatus" type="button" class="btn btn-primary">Update Status</button>
                    </form>
                </div>
                </div>
            </div>
            </div>

            <div class="card">
                <div class="card-header py-2">
                    <h6 class="mb-0 fw-bold" style="font-size: 13px;">Passenger list</h6>
                </div>
                 
                <div class="card-body p-0">
                    <table class="table table-sm passenger-table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>N.</th>
                                <th>Status</th>
                                <th>Route</th>
                                <th>Name</th>
                                <th>action</th>
                            </tr>
                        </thead>
                        <tbody id="passengerTableBody">
                            <!-- Rows will be appended here -->
                        </tbody>
                    </table>
                </div>
                </div>

            <!-- Booking Summary -->
            <div class="summary-section">
                <div class="row">
                    <div class="col-8">
                        <h6 class="fw-bold">Booking for terminal: {{ $terminal_data?->city_terminal_name }}</h6>
                         
                        <p class="mb-1" style="font-size: 12px;">{{ $terminal_data?->terminal->terminal_name }} to {{ $terminal_data?->terminal->to_city_name }} </p>
                        <p class="mb-1" style="font-size: 12px;">Total of this terminal: <span
                                id="terminalTotal">00</span></p>
                        <p class="mb-1" style="font-size: 12px;">Grand total: <span id="grandTotal">00</span>
                        </p>
                    </div>
                    <div class="col-4 text-center">
                        <h6 class="fw-bold">Passenger</h6>
                        <h2 class="text-primary" id="passengerCount">0</h2>
                    </div>
                </div>
                <div class="summary-buttons mt-2" data-message-id="0">
                    <button type="button" class="btn btn-outline-primary" id="reportpPrint" onclick="reportPrint(true)" >Print Motrway Police </button>
                    <button class="btn btn-outline-primary" id="officePrint" onclick="reportPrint()" >Print For Office</button>
                    <button disabled type="button" id="addBus" class="btn btn-success" onclick="dynamicForm()" data-bs-toggle="modal" data-bs-target="#exampleModal">Add Bus </button>
                    <!--<button class="btn btn-outline-secondary">Rent</button>-->
                    <!--<button class="btn btn-outline-success">passenger list</button>-->

                </div>
                
                

            </div>
            

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
        
      <!-- Modal Header -->
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Add Bus for Booking</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <form id="add_bus_for_booking">
          
        </form>
        <div class="alert success" id="alert"></div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" form="add_bus_for_booking" class="btn btn-primary">Save changes</button>
      </div>

    </div>
  </div>
</div>


<script>
function dynamicForm() {
    // Get data from localStorage
    let data = JSON.parse(localStorage.getItem("addFormtData"));
    console.log('data', data);

    if (data) {
        let formFields = document.getElementById("add_bus_for_booking");

        // Build fields dynamically
        formFields.innerHTML = `
        @csrf
        <input type="hidden" class="form-control" name="terminal_id" value="{{$session->terminal->id}}">
        <div class="row g-3">
            <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Travel Date</label>
                <input type="date" class="form-control" name="travel_date" value="${data.travel_date ?? ''}" readonly>
            </div>
</div>
  <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Travel Time</label>
                <input type="time" class="form-control" name="travel_time" value="${data.travel_time ?? ''}" readonly>
            </div>
</div>
  <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">City Terminal</label>
                <input type="text" class="form-control" name="city_terminal" value="${data.city_terminal ?? ''}" readonly>
            </div>
</div>
  <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">From Terminal</label>
                <input type="text" class="form-control" name="from_terminal" value="${data.from_terminal ?? ''}" readonly>
            </div>
</div>
  <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">To Terminal</label>
                <input type="text" class="form-control" name="to_terminal" value="${data.to_terminal ?? ''}" readonly>
            </div>
</div>
      <div class="col-md-6">
            <div class="mb-3">
             <label class="form-label">Bus Number</label>
                 <select class="form-select" name="bus_no" id="bus_no" required>
                    <option value="0000">0000</option>
                    @foreach ($bus_list as $value)
                        <optgroup label="{{ $value?->bus_name }}">
                            <option value="{{ $value?->id }}">{{ $value?->bus_no }}</option>
                        </optgroup>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Adda</label>
                <input type="text" class="form-control" name="adda" value="" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Hakri</label>
                <input type="text" class="form-control" name="hakri" value="" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Other</label>
                <input type="text" class="form-control" name="other" value="" required>
            </div>
        </div>
        <div class="col-md-6">
        <div class="mb-3">
          <label for="other_description" class="form-label">Other Description</label>
          <textarea class="form-control" id="other_description" name="other_description" rows="3"></textarea>
        </div>
        </div>
            </div>
        `;
    }
}

$(document).ready(function () {
    $("#add_bus_for_booking").on("submit", function (e) {
        e.preventDefault();
         

        $.ajax({
            url: "{{ route('admin_user.add.bus.for.booking') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function (response) {
                $('#exampleModal').modal(toggle)
                $("#response").html("<p style='color:green;'>" + response.message + "</p>");
            },
            error: function (xhr) {
                let errors = xhr.responseJSON.errors;
                let errorHtml = "<ul style='color:red;'>";
                $.each(errors, function (key, value) {
                    errorHtml += "<li>" + value[0] + "</li>";
                });
                errorHtml += "</ul>";
                $("#response").html(errorHtml);
            }
        });
    });
});
</script>

            
<script>

  function reportPrint(reportFor){
           
            // Collect form data with the selected seat
            var from_terminal = $('#from_terminal').val()
            var to_terminal = $('#to_terminal').val()
            var city_terminal = $('#city_terminal').val()
            var travel_date = $('#travel_date').val()
            var travel_time = $('#travel_time').val()
            
            var fdata = {
            'from_terminal': from_terminal,
            'to_terminal': to_terminal,
            'city_terminal': city_terminal,
            'travel_date': travel_date,
            'travel_time': travel_time
        };

        fdata._token = '{{ csrf_token() }}';
            $.ajax({
                url: "{{ route('admin_user.report.view') }}",
                type: "POST",
                data: fdata,
                success: function(response) {
                    console.log("response", response);
                    localStorage.setItem("reportData", JSON.stringify(response));                    
                     // Open new tab
                     if(reportFor){
                        window.open("{{ route('admin_user.report.for.police.view') }}", "_blank");
                     }else{
                        window.open("{{ route('admin_user.report.for.office.view') }}", "_blank");
                     }
                    
                },
                error: function(xhr) {
                    console.error("Error:", xhr.responseText);
                    let errorMessage = 'An error occurred while checking seats';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    showNotification(errorMessage, 'error');
                },
                complete: function() {
                    // Re-enable button
                    $('#create_button').prop('disabled', false).text('Check Seat');
                }
            });
        }
</script>

<!--ably code start-->
<script>
    // Ably real-time connection
    let ably;
    let channel;
    const ablyKey = '{{ config('ably.key') }}';
    // console.log(ablyKey);
    // Initialize Ably
    function initializeAbly() {
        try {


            ably = new Ably.Realtime({
                key: ablyKey, // ← Sirf direct key use kar rahe hain ab
                autoConnect: true,
                // recover: true,
                // clientId: 'user_' + Math.random().toString(36).substr(2, 9)
            });

            channel = ably.channels.get('{{ config('ably.channel') }}');

            // Subscribe to new messages
            channel.subscribe('new-message', function(message) {
                console.log(message.data)
                console.log(message.data.status)
                CheckterminalRoute(message.data);
                // if(message.data.status =='seat_hold'){


                // }


                // addNewMessage(message.data);
            });
        } catch (error) {
            console.error('Ably initialization error:', error);
            updateConnectionStatus('disconnected');
        }
    }

    // Add new message to UI
    function CheckterminalRoute(mydata) { // is me ably k sath seat ko update kar raha hun
        let table_id = document.getElementById('timetable_id').value;
        let terminalname = document.getElementById('city_terminal').value;
        let traveldate = document.getElementById('travel_date').value;

        if (terminalname == mydata.city_terminal && table_id == mydata.timetable_id && traveldate == mydata
            .travel_date) {
            $('#seat_id_' + mydata.seat_number).removeClass('available');
            $('#seat_id_' + mydata.seat_number).addClass('hold');
        }
    }

    function addNewMessage(messageData) {
        // Check if message already exists
        if (document.querySelector(`[data-message-id="${messageData.id}"]`)) {
            return;
        }

        const messageDiv = document.createElement('div');
        messageDiv.className = 'message';
        messageDiv.setAttribute('data-message-id', messageData.id);
        messageDiv.innerHTML = `
                    <strong>${messageData.sender_name}:</strong>
                    <p class="mb-1">${messageData.message}</p>
                    <div class="message-time">
                        ${messageData.created_at}
                    </div>
                `;

        messagesContainer.appendChild(messageDiv);

    }

    // Initialize everything
    initializeAbly();
</script>
<!--ably code end-->
<script>
    /**
     * Check if a seat exists and is available for booking
     * @param {number} selected_seat - The seat number to check
     * @returns {boolean} - Returns false if seat is unavailable or validation fails
     */
    // Save item with current time
    // Save with expiry and auto-delete
    // Clean all expired keys on page load
function cleanExpiredKeys() {
  const now = Date.now();
  for (let i = 0; i < localStorage.length; i++) {
    const key = localStorage.key(i);
    try {
      const item = JSON.parse(localStorage.getItem(key));
      if (item && item.expiry && now > item.expiry) {
        localStorage.removeItem(key);
        console.log(`Expired key "${key}" removed`);
      }
    } catch (e) {
      // not JSON → skip
    }
  }
}
function saveWithExpiry(key, value) {
    let ttl =  4 * 60 * 1000
  const item = {
    value: value,
    expiry: Date.now() + ttl
  };
  localStorage.setItem(key, JSON.stringify(item));

  // Auto-delete while page is open
  setTimeout(() => {
    cleanExpiredKeys();
    console.log(`"${key}" deleted after ${ttl / 1000} seconds`);
  }, ttl);
}

// Get value safely (returns null if expired)
function getWithExpiry(key) {
  const itemStr = localStorage.getItem(key);
  if (!itemStr) return null;

  const item = JSON.parse(itemStr);

  if (Date.now() > item.expiry) {
    localStorage.removeItem(key); // cleanup
    return null;
  }
  return item.value;
}

// Run cleanup once on page load
cleanExpiredKeys();


// USAGE EXAMPLE:
// Store "myKey" for 4 minutes
// saveWithExpiry("myKey", "myValue");

    
    let seatsArray = [];
        function addSeat(seat) {
            if(seat == 0){
                seatsArray = []
                return
            }
            seatsArray.push(seat);
            document.getElementById("selected_seats").value = seatsArray.join(', ');
            document.getElementById("seat_nums").innerHTML = seatsArray.join(', ');
            let totals_slected_seats = seatsArray.length;
            document.getElementById("total_slected_seats").value = totals_slected_seats;

            let per_seat_fare = $('#farePerSeat').val();
            let total_fare = per_seat_fare * totals_slected_seats
            document.getElementById("total_slected_fare").value = total_fare;
            document.getElementById("totalFareText").innerHTML = total_fare;

        }

    function checkSeatExist(selected_seat) {
        // Validate input
        if (!selected_seat || isNaN(selected_seat)) {
            console.error('Invalid seat number provided');
            return false;
        }

        // Get the seat element
        let seatDiv = $('#seat_id_' + selected_seat);

        // Check if seat element exists
        if (seatDiv.length === 0) {
            console.error('Seat element not found: ' + selected_seat);
            return false;
        }

        // Check seat availability
        if (seatDiv.hasClass('maleSelected') || seatDiv.hasClass('femaleSelected') || seatDiv.hasClass('hold')) {
            showNotification('Kindly select an available seat to proceed.', 'warning');
            return false;
        }

        // Collect form data with the selected seat
        let formdata = collectAllInputs(selected_seat);
        if (formdata === false) {
            return false;
        }
        // console.log("formdata", formdata);

        // Show loading indicator for the seat
        seatDiv.addClass('processing');

        
        // Example usage
        
        // formdata._token = '{{ csrf_token() }}';
        // Check seat availability via AJAX
           
        $.ajax({
            url: "{{ route('admin_user.check.seat.booked.or.not') }}",
            type: "POST",
            data: formdata,
            success: function(response) {
                console.log(response, 'response when holding seat');
                // Remove processing indicator
                seatDiv.removeClass('processing');

                if (response.response) {
                   
                    // response.dataSaved;
                    // localStorage.setItem('seat_'+response.dataSaved.seat_number, response.dataSaved.seat_number);
                    saveWithExpiry('seat_'+response.dataSaved.seat_number, response.dataSaved.seat_number)
                    let seat = response.dataSaved.seat_number
                    getWithExpiry('seat_'+seat)
                    addSeat(seat);
                    // Handle successful response
                    seatColorChange(seat);
                    SeatsCalculation();
                } else if (response.message) {
                    // Show error message if provided
                    showNotification(response.message, 'error');
                }
            },
            error: function(xhr) {
                // Remove processing indicator
                seatDiv.removeClass('processing');

                // Handle error response
                console.error("Error:", xhr.responseText);
                showNotification('An error occurred while checking seat availability. Please try again.',
                    'error');
            },
            timeout: 10000 // 10 second timeout
        });
    }

    /**
     * Log messages to console (replaces visual notifications)
     * @param {string} message - The message to log
     * @param {string} type - The type of message (success, error, warning, info)
     */
    function showNotification(message, type = 'info') {
        // Only log message to console
        console.log(`${type.toUpperCase()}: ${message}`);
    }

    function routeSelected() {
        let selectElement = document.getElementById('to_terminal');
        // Get selected option
        let selectedOption = selectElement.options[selectElement.selectedIndex];
        let per_seat_fare = selectedOption.getAttribute('data-stop_price');

        // set in input type="time"
        let selectElementTime = document.getElementById('timetable_id');
        let selectedOptiontime = selectElementTime.options[selectElementTime.selectedIndex];
        let formattedTime = selectedOptiontime.getAttribute('data-times');
        document.getElementById('travel_time').value = formattedTime;
        let arrivalformattedTime = selectedOptiontime.getAttribute('data-arrival');
        document.getElementById('arrival_time').value = arrivalformattedTime;
        $('#farePerSeat').val(per_seat_fare);
        
        SeatsCalculation();
        // get data start
        let formdata = collectAllInputs();
        if (formdata == false) {
            return false;
        }
        getSelectedRouteList(formdata);
        // get data end


    }

    function getSelectedRouteList(formdata) {
        $.ajax({
            url: "{{ route('admin_user.get.seat.list.view') }}",
            type: "GET",
            data: formdata,
            success: function(response) {
                // console.log(response.listData);
                if(response){
                   response.listData.forEach(function(seat) {
                    console.log(seat.seat_status);
                    seatColorChange(seat);
                }); 
                }
                
            },
            error: function(xhr) {
                console.error("Error:", xhr.responseText);
            }
        });
    }

        function seatColor(seat_number , type = null){
            $('#seat_id_' + seat_number).removeClass('available maleSelected femaleSelected hold booked');
            if(type == 'male'){
                $('#seat_id_' + seat_number).addClass('maleSelected');
            }else if(type == 'female'){
                $('#seat_id_' + seat_number).addClass('femaleSelected');
            }else if(type == 'hold'){
                $('#seat_id_' + seat_number).addClass('hold');
            }else{
                 $('#seat_id_' + seat_number).addClass('available');
            }
            
        }
    // Generic function to update seat color based on status
    function seatColorChange(seat) {
        // seat can be an object { seat_number, seat_status } or a number (selected_seat)
        var seatNumber = typeof seat === 'object' ? seat.seat_number : seat;
        var seatStatus = typeof seat === 'object' && typeof seat.seat_status !== 'undefined' ? seat.seat_status : null;

        // Always clear previous classes
        $('#seat_id_' + seatNumber).removeClass('available maleSelected femaleSelected hold booked');

        // If status is provided, apply based on status
        if (seatStatus !== null) {
            if (seatStatus == 0) {
                $('#seat_id_' + seatNumber).addClass('available');
            } else if (seatStatus == 1) {
                $('#seat_id_' + seatNumber).addClass('hold');
            } else if (seatStatus == 2) {
                $('#seat_id_' + seatNumber).addClass('maleSelected');
            } else if (seatStatus == 3) {
                $('#seat_id_' + seatNumber).addClass('femaleSelected');
            } else if (seatStatus == 4) {
                $('#seat_id_' + seatNumber).addClass('booked');
            }
            return;
        }

        // If status isn't provided, infer from current selection context (toggle selection use-case)
        // Example: default to 'hold' when toggling a seat without explicit status
        $('#seat_id_' + seatNumber).addClass('hold');
    }


    /**
     * Collect all required input values from the form
     * @param {string|number} selected_seat - The selected seat number (optional)
     * @returns {Object|boolean} - Returns form data object or false if validation fails
     */
    function collectAllInputs(selected_seat = '') {
        // Initialize variables
        let data = {};
        let errors = [];
        // Removed city_terminal from required fields as it's a readonly field
        let requiredFields = ['travel_date', 'travel_time', '_token'];
        let nonRequiredFields = ['city_terminal', 'from_terminal', 'to_terminal',
            'timetable_id'
        ]; // Fields to collect but not validate

        // Clear all previous error messages
        $('.error-message').empty();

        // Collect form data from required fields
        requiredFields.forEach(function(fieldName) {
            let field = $('[name="' + fieldName + '"]');
            let value = field.val();

            if (value && value.trim() !== '') {
                data[fieldName] = value.trim();
            } else {
                errors.push(fieldName);
                $('#error_' + fieldName).html("<span class='text-danger error-message'>" +
                    fieldName.replace('_', ' ') + " field is required</span>");
            }
        });

        // Collect data from non-required fields (like readonly fields)
        nonRequiredFields.forEach(function(fieldName) {
            let field = $('[name="' + fieldName + '"], #' + fieldName); // Try by name or id
            let value = field.val();

            if (value && value.trim() !== '') {
                data[fieldName] = value.trim();
            }
        });

        // Map from_terminal to timetable_id for controller compatibility
        if (data.from_terminal && !data.timetable_id) {
            data.timetable_id = data.from_terminal;
        }

        // Map from_terminal to city_terminal for controller compatibility
        if (data.from_terminal && !data.city_terminal) {
            // Get the selected option text to use as city_terminal
            let selectedOption = $('#from_terminal option:selected').text();
            if (selectedOption && selectedOption !== 'Select Route') {
                data.city_terminal = selectedOption;
            }
        }

        // Add seat number to data if provided
        if (selected_seat) {
            data['seat_number'] = selected_seat;
        }

        // Return data if valid, otherwise show error and return false
        if (errors.length === 0) {
            return data;
        } else {
            showNotification('Please fill in all required fields.', 'warning');
            return false;
        }
    }

    function selectSeatNo(selected_seat) {

        let currentSeatCount = $('.seat_no').attr('seat_count');
        currentSeatCount = parseInt(currentSeatCount) + parseInt(1);
        $('.seat_no').attr('seat_count', currentSeatCount);

        $('#Seat').val(currentSeatCount);

        let exist_seat_no = $('.seat_no').html();
        exist_seat_no = exist_seat_no +
            "<span class='un_select_seat  bg-primary  m-1' style='width:20px; height:20px;color: white; padding:4px'>" +
            selected_seat + "</span>"
        $('.seat_no').html(exist_seat_no);

        SeatsCalculation();
    }

    function ShowOtherArea() {
        // alert('abc');
        $('#hidden_div_1').removeClass('d-none');
        $('#hidden_div_2').removeClass('d-none');
        $('#save_button').removeClass('d-none');
        $('#create_button').addClass('d-none');

    }

    function hideOtherArea() {
        // alert('abc');
        $('#hidden_div_1').addClass('d-none');
        $('#hidden_div_2').addClass('d-none');
        $('#save_button').addClass('d-none');
        $('#create_button').removeClass('d-none');
    }

    function SeatsCalculation() {
        let fare_per_seat = $('#farePerSeat').val() || 0;
        // let seats = $('#Seat').val() || 0;
        let selected_seats = $('#total_slected_seats').val() || 0;
        // alert(fare_per_seat+' - '+selected_seats)
        let cash_rec = $('#cashRec').val() || 0;
        let totalFare = 0;
        let changeOver = 0;

        totalFare = parseInt(fare_per_seat) * parseInt(selected_seats);
        $('#total_slected_fare').val(totalFare);
        $('.fare').html(totalFare);

        changeOver = parseInt(cash_rec) - parseInt(totalFare);
        $('#changeOver').val(changeOver);
    }
    $(document).ready(function() {
        $(document).on('click', '.un_select_seat', function() {
            let get_seat = $(this).text();
            $(this).remove();

            let currentSeatCount = $('.seat_no').attr('seat_count');
            if (currentSeatCount > 0) {
                currentSeatCount = parseInt(currentSeatCount) - parseInt(1);
                $('.seat_no').attr('seat_count', currentSeatCount);

                $('#Seat').val(currentSeatCount);
            }

        });
        $('#farePerSeat').on('keyup', function() {
            SeatsCalculation();
        });

        $('#Seat').on('keyup', function() {
            SeatsCalculation();
        });

        $('#cashRec').on('keyup', function() {
            SeatsCalculation();
        });
    });
</script>
<!-- Add Passenger Modal -->
<div class="modal fade" id="addPassengerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Passenger</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="passengerForm">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="passengerName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="passengerPhone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Route</label>
                        <select class="form-select" id="passengerRoute">
                            <option value="Fsd - Lhr">Fsd - Lhr</option>
                            <option value="Lhr - Khi">Lhr - Khi</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Status</label>
                        <select class="form-select" id="paymentStatus">
                            <option value="cash">Cash</option>
                            <option value="Phone">Phone</option>
                            <option value="Jazz cash">Jazz Cash</option>
                            <option value="Easy Paisa">Easy Paisa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Selected Seats</label>
                        <input type="text" class="form-control" id="selectedSeatsDisplay" readonly>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="savePassengerBtn">Save</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/jquery.mask.min.js') }}"></script>

<script>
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



    setTimeout(function() {
        if (document.getElementById('travel_date')) {
            flatpickr("#travel_date", {
                dateFormat: "Y-m-d",
                minDate: "today"
            });
        }
    }, 500);


    // =============================================================================Loading Image code Start
    // document.querySelectorAll('.submit-btn').forEach(function(button) {
    //     button.addEventListener('click', function () {
    //         document.getElementById('loader').style.display = 'block';
    //     });
    // });

    // =============================================================================Loading Image code End
</script>
@endsection
