@extends('layouts.admin_app')
@section('content')
@section('title', 'Apply | Discount')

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
    <div class="breadcrumb-title pe-3">Discount</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Apply Discount</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        
        <div class="text-end mb-2">
            <a href="{{ route('admin.discount.list.view') }}" class="btn btn-primary btn-sm box-shadow">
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
                <h5 class="mb-4">Apply Discount Here</h5>
            
                <form action="" method="post">
                    @csrf
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            From Date  <span class="text-danger me-1 "></span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group flatpickr flatpickr-date" >
                              <input type="text" class="form-control" placeholder="Select date" value="" name="from_date" data-input >
                              <span class="input-group-text input-group-addon" data-toggle><i class="bx bx-calendar " style="font-size: 12px;" ></i></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">To Date <span class="text-danger me-1"></span></label>
                        <div class="col-sm-9">
                            <div class="input-group flatpickr flatpickr-date" >
                              <input type="text" class="form-control" placeholder="Select date" value="" name="to_date" data-input >
                              <span class="input-group-text input-group-addon" data-toggle><i class="bx bx-calendar " style="font-size: 12px;" ></i></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Start Time <span class="text-danger me-1"></span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-time'></i></span>
                                <input type="time" class="form-control" name="start_time" value="{{ old('start_time') }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">End Time <span class="text-danger me-1"></span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-time'></i></span>
                                <input type="time" class="form-control" name="end_time" value="{{ old('end_time') }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Route <span class="text-danger me-1"></span></label>
                        <div class="col-sm-9">
                            <div class="d-flex align-items-center">
                                <span class="me-2"><i class='bx bx-refresh fs-5'></i></span>
                                <select class="form-select select2" name="departure" style="width: 100%;">
                                    <option selected disabled>Select Route</option>
                                    <option value="FSD - LHR">FSD - LHR</option>
                                    <option value="Karachi">KAR - LHR</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="input53" class="col-sm-3 col-form-label fw-bold">Discount Apply</label>
                        <div class="col-sm-9 d-flex align-items-center">
                            <div class="form-check me-2">
								<input class="form-check-input" type="checkbox" name="ios" value="ios" id="ios" style="border: 1px solid black;">
								<label class="form-check-label" for="ios">IOS <i class="lni lni-apple"></i></label>
							</div>
							<div class="form-check me-2">
								<input class="form-check-input" type="checkbox" name="andriod" value="andriod" id="andriod" style="border: 1px solid black;">
								<label class="form-check-label" for="andriod">Andriod <i class="lni lni-android"></i></label>
							</div>
							<div class="form-check me-2">
								<input class="form-check-input" type="checkbox" name="website" value="website" id="website" style="border: 1px solid black;">
								<label class="form-check-label" for="website">Website <i class="lni lni-world"></i></label>
							</div>
							<div class="form-check me-2">
								<input class="form-check-input" type="checkbox" name="counter" value="counter" id="counter" style="border: 1px solid black;">
								<label class="form-check-label" for="counter">Counter <i class="lni lni-bus"></i></label>
							</div>
                        </div>
                    </div>
                    

                    <div class="row">
                        <label class="col-sm-3 col-form-label fw-bold"></label>
                        <div class="col-sm-9">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" name="submit_button" value="" class="btn btn-primary px-4 submit-btn">Apply</button>
                            </div>
                        </div>
                    </div>
                    </from>
            </div>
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
