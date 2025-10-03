@extends('layouts.admin_app')
@section('content')
@section('title', 'Add | Terminal Fare')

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
    <div class="breadcrumb-title pe-3">Fare</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Add Fare</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="text-end mb-2">
            <a href="{{ route('admin.terminal.list.view') }}" class="btn btn-primary btn-sm box-shadow">
                <i class="me-1 bx bx-arrow-back"></i> Go to list
            </a>
        </div>
        <div class="card box-shadow">
            <div class="card-body p-4"> 
                <form action="" method="GET">
                    @csrf
                    <div class="row mb-3">
                        <label class="col-form-label fw-bold">Select Terminal <span class="text-danger me-1">*</span></label>
                        <div class="col-sm-8 d-flex align-items-center">
                            <!--<span class="me-2"><i class='bx bx-refresh fs-5'></i></span>-->
                            <select  class="form-select select2 form-control" name="city_terminal" style="width: 100%;">
                                @foreach($terminal_list as $value)
                                    <option 
                                        {{ (isset($terminal_id) && $terminal_id == $value?->id) ? 'selected' : '' }} 
                                        value="{{base64_encode($value?->id)}}">
                                            {{$value?->terminal_name}} -To- {{$value?->to_city_name}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-4 col-12">
                            <!--<label class="col-form-label"></label>-->
                            <button type="submut" class="form-control btn btn-primary btn-sm">
                                <i class="bx bx-search me-1"></i>Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-lg-12">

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
            
        @if($terminal_id != 0)
            <div class="card-body p-4">
                <h5 class="mb-4">Add Fare Here</h5>
                <form action="{{route('admin.save.update.route.fare.action')}}" method="post">
                    @csrf
                    
                    @php
                        $stop_loop = 1;
                    @endphp
                    
                    @foreach($time_list?->terminalStop as $key =>  $stop)
                        <h5 class="text-center bg-success text-white p-2">{{ $stop?->city_terminal_name }}</h5>
                    @if($key == 0)
                    <div class="row mb-3 card-body" style="background-color:#c1e4f1; padding-bottom: 2rem !important;">
                        <input type="hidden" name="terminal_id" value="{{ $time_list->id }}">
                        <input type="hidden" name="terminal_stop_id[]" value="{{ $stop?->id }}">
                         <input type="hidden" name="stop_id[]" value="0">
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">From <span class="text-danger me-1">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-refresh'></i></span>
                                <input type="text" class="form-control" name="departure[]" value="{{ $time_list?->terminal_name }}" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">To <span class="text-danger me-1">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-refresh'></i></span>
                                <input type="text" class="form-control" name="destination[]" value="{{ $time_list?->to_city_name }}" readonly>
                            </div>
                        </div>
                        
                       
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">Regular Price <span class="text-danger me-1"></span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-money'></i></span>
                                <input type="number" class="form-control" name="regular_price[]" value="">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">Discount Price <span class="text-danger me-1"></span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-money'></i></span>
                                <input type="number" class="form-control" name="discount_price[]" value="">
                            </div>
                        </div>
                    
                    </div>
                    @endif
                 @foreach($stop?->stops as $stp_value)
                    <div class="row mb-3 card-body" style="background-color:#c1e4f1; padding-bottom: 2rem !important;">
                        <input type="hidden" name="terminal_stop_id[]" value="{{ $stop?->id }}">
                        <input type="hidden" name="stop_id[]" value="{{ $stp_value?->id }}">
                        
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">From <span class="text-danger me-1">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-refresh'></i></span>
                                <input type="text" class="form-control" name="departure[]" value="{{ $time_list?->terminal_name }}" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">To <span class="text-danger me-1">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-refresh'></i></span>
                                <input type="text" class="form-control" name="destination[]" value="{{ $stp_value?->stop_name }}" readonly>
                            </div>
                        </div>
                        
                       
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">Regular Price <span class="text-danger me-1"></span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-money'></i></span>
                                <input type="number" class="form-control" name="regular_price[]" value="">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">Discount Price <span class="text-danger me-1"></span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-money'></i></span>
                                <input type="number" class="form-control" name="discount_price[]" value="">
                            </div>
                        </div>
                    
                    </div>
                   
                    @if(isset($stop?->stops[$stop_loop]) && count($stop?->stops) != $stop_loop)
                        <div class="row mb-3 card-body" style="background-color:#c1e4f1; padding-bottom: 2rem !important;">
                        
                        <input type="hidden" name="terminal_stop_id[]" value="{{ $stop?->id }}">
                        <input type="hidden" name="stop_id[]" value="{{ $stp_value?->id }}">
                        
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">From <span class="text-danger me-1">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-refresh'></i></span>
                                <input type="text" class="form-control" name="departure[]" value="{{ $stp_value?->stop_name }}" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">To <span class="text-danger me-1">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-refresh'></i></span>
                                <input type="text" class="form-control" name="destination[]" value="{{ $stop?->stops[$stop_loop]->stop_name }}" readonly>
                            </div>
                        </div>
                        
                       
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">Regular Price <span class="text-danger me-1"></span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-money'></i></span>
                                <input type="number" class="form-control" name="regular_price[]" value="">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">Discount Price <span class="text-danger me-1"></span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-money'></i></span>
                                <input type="number" class="form-control" name="discount_price[]" value="">
                            </div>
                        </div>
                    
                    </div>
                    @endif
                    @php
                        $stop_loop += 1;
                    @endphp
                    <div class="row mb-3 card-body" style="background-color:#c1e4f1; padding-bottom: 2rem !important;">
                        
                        <input type="hidden" name="terminal_stop_id[]" value="{{ $stop?->id }}">
                        <input type="hidden" name="stop_id[]" value="{{ $stp_value?->id }}">
                        
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">From <span class="text-danger me-1">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-refresh'></i></span>
                                <input type="text" class="form-control" name="departure[]" value="{{ $stp_value?->stop_name }}" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">To <span class="text-danger me-1">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-refresh'></i></span>
                                <input type="text" class="form-control" name="destination[]" value="{{ $time_list?->to_city_name }}" readonly>
                            </div>
                        </div>
                        
                       
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">Regular Price <span class="text-danger me-1"></span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-money'></i></span>
                                <input type="number" class="form-control" name="regular_price[]" value="">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">Discount Price <span class="text-danger me-1"></span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-money'></i></span>
                                <input type="number" class="form-control" name="discount_price[]" value="">
                            </div>
                        </div>
                    
                    </div>
                    @endforeach
                    @endforeach
                    
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="">
                                <button type="submit" name="submit_button" value="admin.add.terminal.time.view" class="btn btn-primary px-4 submit-btn float-end">Save</button>
                                <button type="submit" name="submit_button" value="admin.timetable.list.view" class="btn btn-primary px-4 submit-btn me-2 float-end">Save & List</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        </div>
    </div>
</div>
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
