@extends('layouts.admin_app')
@section('content')
@section('title', 'Edit | Timetable')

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
                <li class="breadcrumb-item active" aria-current="page">Edit Timetable</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">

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
                <h5 class="mb-4">Update Timetable Here</h5>
                <form action="{{route('admin.save.update.terminal.time.table.action',base64_encode($time_detail[0]->id ?? 0))}}" method="post">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-12 col-lg-12 text-center">
                            All <span class="text-danger">(*)</span> fields are required.
                        </div>
                    </div>
                    @foreach($time_detail as $key=>$val)
                    
                    @if($key == 0)
                    <input type="hidden" name="terminal_id" id="terminal_id" value="{{$val->terminal_id}}">
                    
                    <div class="row mb-3">
                        <label for="" class="col-sm-3 col-form-label fw-bold">
                            Departure<span class="text-danger me-1">*</span>
                        </label>
                        <div class="col-sm-9 d-flex align-items-center">
                            <span class="me-2"><i class='bx bx-refresh fs-5'></i></span>
                            <select id="departure" class="form-select select2" name="departure" style="width: 100%;">
                                @foreach($terminal_list as $value)
                                <option data-terminalid="{{$value->id}}" value="{{$value->terminal_name}}" {{($val->terminal_id == $value->id)?'selected':''}}>{{$value->terminal_name}}</option>
                                @endforeach
                            </select>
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
                            $('#terminal_id').val(terminalId);
                            // Agar change hone par bhi lena hai
                            $('#departure').on('change', function () {
                                let terminalId = $(this).find('option:selected').data('terminalid');
                                $('#terminal_id').val(terminalId);
                                updateDestinationOptions();
                            });
                            
                            // Page load pe bhi update karna
                            updateDestinationOptions();
                        });
                        
                        
                    </script>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Destination<span class="text-danger me-1">*</span></label>
                        <div class="col-sm-9 d-flex align-items-center">
                            <span class="me-2"><i class='bx bx-refresh fs-5'></i></span>
                            <select id="destination" class="form-select select2" name="destination" style="width: 100%;">
                                <option selected disabled value=''>Select Destination</option>
                                @foreach($terminal_list as $value)
                                    <option  value="{{$value->terminal_name}}" {{($val->destination == $value->terminal_name)?'selected':''}}>{{$value->terminal_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif
                    <div id="delete_{{$loop->iteration}}">
                        <input type="hidden" name="update_id[]" value="{{$val->id}}">
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label fw-bold">Departure Time. <span class="text-danger me-1"></span></label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-time'></i></span>
                                    <input type="time" class="form-control" name="departure_time[]" value="{{ $val->departure_time }}">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label fw-bold">Arrival Time. <span class="text-danger me-1"></span></label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-time'></i></span>
                                    <input type="time" class="form-control" name="arrival_time[]" value="{{ $val->arrival_time }}">
                                    <button type="button" class="btn btn-danger ms-2 remove-field" onclick="removeRoute('{{ base64_encode($val->id) }}','{{$loop->iteration}}')"> Delete</button>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    
                    @if($loop->last)
                        <div id="time-fields-wrapper"></div>
                        
                         <div class="row mb-3">
                            <label class="col-sm-3 col-form-label fw-bold">Regular Price <span class="text-danger me-1"></span></label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-money'></i></span>
                                    <input type="number" class="form-control" name="regular_price" value="{{ $val->regular_price }}">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label fw-bold">Discount Price <span class="text-danger me-1"></span></label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-money'></i></span>
                                    <input type="number" class="form-control" name="discount_price" value="{{ $val->discount_price }}">
                                </div>
                            </div>
                        </div>
                        
                    @endif
                    
                    @endforeach
                    <!-- Add More Button -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold"><span class="text-danger me-1"></span></label>
                        <div class="text-end mb-3 col-sm-9">
                            <button type="button" class="btn btn-success form-control col-sm-6" id="add-more">+ Add More</button>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label"></label>
                        <div class="col-sm-9">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" name="submit_button" value="admin.edit.timetable.view" class="btn btn-primary px-4 submit-btn">Update</button>
                                <button type="submit" name="submit_button" value="admin.timetable.list.view" class="btn btn-primary px-4 submit-btn">Update & List</button>
                            </div>
                        </div>
                    </div>
                    </from>
            </div>
        </div>
    </div>
</div>

<script>
function removeRoute(encodedId,delete_id) {
    if(!confirm("Are you sure you want to delete this record?")) {
        return;
    }

    $.ajax({
        url: "{{ route('admin.delete.timetable.action.function', ':id') }}".replace(':id', encodedId),
        type: "get",
        data: {
            _token: "{{ csrf_token() }}"  // Laravel CSRF token
        },
        success: function(response) {
            if (response.success) {
                // alert(response.message ?? "Deleted successfully!");
                // alert(encodedId);
                // $('#delete_' + delete_id).fadeOut(400, function() {
                    $('#delete_'+delete_id).remove();
                // });
                // $('#delete_'+encodedId).remove();
                // location.reload(); // Page reload (or remove row from DOM if you want)
            } else {
                alert("Something went wrong!");
            }
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            alert("Error deleting record!");
        }
    });
}
</script>


<script>
$(document).ready(function () {
    // Add more fields
    $('#add-more').click(function () {
        let newFields = `
        <input type="hidden" name="update_id[]" value="0">
        <div class="time-fields row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Departure Time. <span class="text-danger me-1">*</span></label>
            <div class="col-sm-9">
                <div class="input-group mb-2">
                    <span class="input-group-text"><i class='bx bx-time'></i></span>
                    <input type="time" class="form-control" name="departure_time[]">
                </div>
            </div>

            <label class="col-sm-3 col-form-label fw-bold">Arrival Time. <span class="text-danger me-1">*</span></label>
            <div class="col-sm-9">
                <div class="input-group mb-2">
                    <span class="input-group-text"><i class='bx bx-time'></i></span>
                    <input type="time" class="form-control" name="arrival_time[]">
                    <button type="button" class="btn btn-danger ms-2 remove-field">Remove</button>
                </div>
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
