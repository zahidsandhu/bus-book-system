@extends('layouts.admin_app')
@section('content')
@section('title', 'Add | Timetable')

<style scoped>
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
.box-shadow{
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
}
.loading-img{
    width:200px;
    height:auto;
}
.pt-44{
    padding-top:44px;
}
</style>

<div id="loader" style="display: none;">
    <img class="loading-img" src="{{ asset('assets/loader.gif') }}" alt="Loading...">
</div>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Timetable</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Add Timetable</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-10 mx-auto">

        <div class="text-end mb-2">
            <a href="{{ route('admin.timetable.list.view') }}" class="btn btn-primary btn-sm box-shadow">
                <i class="me-1 bx bx-arrow-back"></i> Go to list
            </a>
        </div>
            
            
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
                <h5 class="mb-4">Search Timetable Here</h5>
                <form action="{{ route('admin.add.timetable.view') }}" method="GET">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-12 col-lg-12 text-center">
                            All <span class="text-danger">(*)</span> fields are required.
                        </div>
                    </div>
                    <!--<input type="hidden" name="city_terminal" id="cityterminal">-->
                    <input type="hidden" name="terminals_id" id="terminal_id">
                    <div class="row mb-3">
                        <div class="col-lg-5">
                            <label for="" class="col-form-label fw-bold">
                                Departure & Destination<span class="text-danger me-1">*</span>
                            </label>
                            <div class="">
                                <!--<span class="me-2"><i class='bx bx-refresh fs-5'></i></span>-->
                                <select id="departure" class="form-select select2" name="departure" style="width: 100%;">
                                    @foreach($terminal_list as $value)
                                        <!--foreach($value->city_terminal as $val)-->
                                        <!--data-cityterminal="$val}}"-->
                                            <option data-terminalid="{{$value->id}}"  value="{{$value->terminal_name}}">{{$value->terminal_name}} <b>To</b> {{$value->to_city_name}}</option>
                                        <!--endforeach-->
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <label for="" class="col-form-label fw-bold">
                                No of Departure Time<span class="text-danger me-1">*</span>
                            </label>
                            <input type="number" class="form-control" value="{{ $no_of_departure ?? ''  }}" name="no_of_departure" min="1" max="50">
                        </div>
                        
                        <div class="col-sm-3">
                            <label for="" class="col-form-label fw-bold mt-3"></label>
                            <div class="">
                                <button type="submit" class="btn btn-primary px-4 "><i class="bx bx-time me-2"></i>Add Times</button>
                            </div>
                        </div>
                    </div>
                    
                    <script>
                            $(document).ready(function (){
                                function updateDestinationOptions() {
                                    let selectedDeparture = $('#departure').val();
                                    $('#destination option').prop('disabled', false); // sab enable karo
                                    if (selectedDeparture) {
                                        // jiska value departure me select hua hai usko disable karo
                                        $('#destination option[value="' + selectedDeparture + '"]').prop('disabled', true);
                                    }
                                }
                            // Document ready pe selected option ka terminalid le lo
                            let terminalId = $('#departure option:selected').data('terminalid');
                            // let city_terminal = $('#departure option:selected').data('cityterminal');
                            $('#terminal_id').val(terminalId);
                            // $('#cityterminal').val(city_terminal);
                            // Agar change hone par bhi lena hai
                            $('#departure').on('change', function () {
                                let terminalId = $(this).find('option:selected').data('terminalid');
                                // let city_terminal = $(this).find('option:selected').data('cityterminal');
                                // $('#cityterminal').val(city_terminal);
                                $('#terminal_id').val(terminalId);
                                updateDestinationOptions();
                            });
                            
                            // Page load pe bhi update karna
                            updateDestinationOptions();
                        });
                        
                    </script>
            </form>
            </div>
        </div>
            
            
    @if(isset($departure))   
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
                <h5 class="mb-4">Add Timetable Here</h5>
                <form action="{{route('admin.save.update.terminal.time.table.action')}}" method="post">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-12 col-lg-12 text-center">
                            All <span class="text-danger">(*)</span> fields are required.
                        </div>
                    </div>
                    <!--<input type="hidden" name="city_terminal" id="cityterminal">-->
                    <input type="hidden" name="terminal_id" value="{{ $search_data?->id }}">
                    <input type="hidden" name="departure_destination" value="{{ $search_data?->terminal_name }} -To- {{ $search_data?->to_city_name }}">
                    
                
                    <div class="row">
                        
                        @foreach($search_data?->terminalStop as $key => $terminal)
                        <input type="hidden" name="terminal_stop_id[]" value="{{ $terminal?->id }}">
                            <div class="col-12 col-lg-12 mb-2">
                                <label class="col-form-label fw-bold">Terminal Name. <span class="text-danger me-1"></span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-terminal'></i></span>
                                    <input type="text" class="form-control" name="terminal_name[]" value="{{ $terminal?->city_terminal_name }}" readonly>
                                </div>
                            </div>
                            
                            
                            
                            @for($i = 1; $i <= $no_of_departure; $i++)
                            <div class="card" style="background-color: rgb(214 225 235) !important;">
                                <div class="card-body mb-2">
                                    
                            <div class="row">
                                
                            
                            <div class="col-lg-3 mb-2 pt-44">
                                <b>{{ $search_data?->terminal_name }}</b> To <b>{{ $search_data?->to_city_name }}</b>
                            </div>
                            <div class="col-12 col-lg-3 mb-2">
                                    <label class="col-form-label fw-bold">Bus Arrival Time. <span class="text-danger me-1"></span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class='bx bx-bus'></i></span>
                                        <input type="time" class="form-control" name="bus_arrival_time_{{$key}}[]" value="">
                                    </div>
                                </div>
                            <div class="col-12 col-lg-3 mb-2">
                                    <label class="col-form-label fw-bold">Departure Time. <span class="text-danger me-1">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class='bx bx-time'></i></span>
                                        <input type="time" class="form-control" name="departure_time_{{$key}}[]">
                                    </div>
                                </div>
                               
                               
                                
                               <div class="col-12 col-lg-3 mb-2 d-flex justify-content-end pt-44">
                                    <div class="input-group w-auto">
                                        <label class="mb-0">
                                            Online Booking Time
                                            <input type="checkbox" checked onchange='setOnlineValue(this,"t","{{$key.$i}}")' >
                                            <input type="hidden"  id="terminalOnline_{{ $key.$i }}" name="online_booking_time_{{ $key }}[]" value="1">
                                        </label>
                                    </div>
                                </div>
                            
                            
                            @foreach($terminal?->stops as $stopKey =>  $stop)
                            
                                <div class="col-12 col-lg-3 mb-2 pt-44">
                                     <strong class="fw-bold">{{ $stop?->stop_name }} <span class="text-danger me-1"></span></strong> (<small>Stop</small>)
                                    <input type="hidden" name="stop_name_{{$terminal->id.$i}}[]" value="{{ $stop?->stop_name }}">
                                </div>
                                
                                <div class="col-12 col-lg-3 mb-2">
                                    <label class="col-form-label fw-bold">Bus Arrival Time. <span class="text-danger me-1"></span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class='bx bx-bus'></i></span>
                                        <input type="time" class="form-control" name="stop_bus_arrival_time_{{$terminal->id.$i}}[]" value="">
                                    </div>
                                </div>
                                
                               <div class="col-12 col-lg-3 mb-2">
                                    <label class="col-form-label fw-bold">Departure Time. <span class="text-danger me-1">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class='bx bx-time'></i></span>
                                        <input type="time" class="form-control" name="stop_departure_time_{{$terminal->id.$i}}[]">
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-3 mb-2 d-flex justify-content-end pt-44">
                                    <div class="input-group w-auto">
                                        <label class="mb-0">
                                            Online Booking Time
                                            <input type="checkbox" checked onchange='setOnlineValue(this,"s","{{$stopKey.$i.$key}}")'>
                                            <input type="hidden"  id="stopOnline_{{ $stopKey.$i.$key }}" name="stop_online_booking_time_{{$terminal->id.$i}}[]" value="1">
                                        </label>
                                    </div>
                                </div>
                                
                                @if($stopKey === $terminal?->stops->keys()->last())
                                <div class="col-lg-3 mb-2 pt-44">
                                    <b>{{ $search_data?->to_city_name }}</b> <span class="text-danger">(Last Stop)</span>
                                </div>
                                <div class="col-12 col-lg-3 mb-2">
                                    <label class="col-form-label fw-bold">Destination Time</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class='bx bx-bus'></i></span>
                                        <input type="time" class="form-control" name="last_destination_time_{{$key}}[]" value="">
                                    </div>
                                </div>
                                @endif
                            @endforeach
                            
                            @if($terminal?->stops->isEmpty())
                                <div class="col-lg-3 mb-2 pt-44">
                                    <b>{{ $search_data?->to_city_name }}</b> <span class="text-danger">(Last Stop)</span>
                                </div>
                                <div class="col-12 col-lg-3 mb-2">
                                    <label class="col-form-label fw-bold">Destination Time</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class='bx bx-bus'></i></span>
                                        <input type="time" class="form-control" name="last_destination_time_{{$key}}[]" value="">
                                    </div>
                                </div>
                            @endif
                                </div>
                                </div>
                            </div>
                            @endfor
                        @endforeach
                    </div>
                    
                    
                    <div id="time-fields-wrapper"></div>
                    <!-- Add More Button -->
                    <div class="row d-none">
                        <label class="col-form-label fw-bold"><span class="text-danger me-1"></span></label>
                        <div class="text-end mb-3 col-sm-12">
                            <button type="button" class="btn btn-success form-control col-sm-6" id="add-more">+ Add More</button>
                        </div>
                    </div>
                     <div class="row d-none">
                         <div class="col-12 col-lg-6 mb-2">
                            <label class="col-form-label fw-bold">Regular Price <span class="text-danger me-1">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-money'></i></span>
                                <input type="number" class="form-control" name="regular_price" value="">
                            </div>
                         </div>
                        <div class="col-12 col-lg-6 mb-2">
                            <label class="col-form-label fw-bold">Discount Price <span class="text-danger me-1"></span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-money'></i></span>
                                <input type="number" class="form-control" name="discount_price" value="">
                            </div>
                        </div>
                    </div>
                    <!--<div class="row mb-3">-->
                        
                    <!--</div>-->
                    
                    <div class="row">
                        <!--<label class="col-sm-3 col-form-label"></label>-->
                        <div class="col-sm-12">
                            <div class="d-flex justify-content-end gap-3">
                                <button type="submit" name="submit_button" value="admin.add.timetable.view" class="btn btn-primary px-4 submit-btn">Save</button>
                                <button type="submit" name="submit_button" value="admin.timetable.list.view" class="btn btn-primary px-4 submit-btn">Save & List</button>
                            </div>
                        </div>
                    </div>
            </form>
            </div>
        </div>
    @endif
    </div>
</div>

<script>

 function setOnlineValue(event ,type , mykey){
    //  alert(mykey);
     if(type == 't'){
         if ($(event).is(':checked')) {
            $('#terminalOnline_'+mykey).val(1);
        } else {
            $('#terminalOnline_'+mykey).val(0);
        }
     }
     if(type == 's'){
         if ($(event).is(':checked')) {
            $('#stopOnline_'+mykey).val(1);
        } else {
            $('#stopOnline_'+mykey).val(0);
        }
     }
 }



$(document).ready(function () {
    // Add more fields
    $('#add-more').click(function () {
        let newFields = `
        <div class="time-fields row mb-3 bg-secondary pb-4 text-white">
            <div class="col-12 col-lg-4">
                <label class="col-form-label fw-bold">Departure Time. <span class="text-danger me-1">*</span></label>
                <div class="input-group mb-2">
                    <span class="input-group-text"><i class='bx bx-time'></i></span>
                    <input type="time" class="form-control" name="departure_time[]">
                </div>
            </div>
           <div class="col-12 col-lg-4">
                <label class="col-form-label fw-bold">Arrival Time. <span class="text-danger me-1">*</span></label>
                <div class="input-group mb-2">
                    <span class="input-group-text"><i class='bx bx-time'></i></span>
                    <input type="time" class="form-control" name="arrival_time[]">
                </div>
           </div>
           <div class="col-12 col-lg-4 mb-2">
                <label class="col-form-label fw-bold">Bus Arrival Time. <span class="text-danger me-1"></span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class='bx bx-bus'></i></span>
                    <input type="time" class="form-control" name="bus_arrival_time[]" value="">
                </div>
            </div>
           <div class="col-12 col-lg-12">
                <button type="button" class="btn btn-danger form-control remove-field">Remove</button>
           </div>

            
        </div>
        `;
        $('#time-fields-wrapper').append(newFields);
    });

    // Remove specific fields
    $(document).on('click', '.remove-field', function () {
        $(this).closest('.time-fields').remove();
    });
});
</script>



<script>
// =============================================================================Loading Image code Start 
document.querySelectorAll('.submit-btn').forEach(function(button) {
    button.addEventListener('click', function () {
        document.getElementById('loader').style.display = 'block';
    });
});
// =============================================================================Loading Image code End 
</script>
@endsection
