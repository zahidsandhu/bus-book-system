@extends('layouts.admin_app')
@section('content')
@section('title', 'Edit | Route')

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
    <div class="breadcrumb-title pe-3">Route</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Edit Route</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">

        <div class="text-end mb-2">
            <a href="{{ route('admin.departure.list.view') }}" class="btn btn-primary btn-sm">
                <i class="me-1 bx bx-arrow-back"></i> Go to list
            </a>
        </div>

        <div class="card">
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
                <h5 class="mb-4">Update Route Here</h5>
                <form action="" method="post">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-12 col-lg-12 text-center">
                            All <span class="text-danger">(*)</span> fields are required.
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="" class="col-sm-3 col-form-label fw-bold">Bus <span class="text-danger me-1">*</span></label>
                        <div class="col-sm-9 d-flex align-items-center">
                            <span class="me-2"><i class='bx bx-bus fs-5'></i></span>
                            <select id="" class="form-select select2" name="bus_name" style="width: 100%;">
                                <option value="AC">BS Sons</option>
                                <option value="Non-AC">Lahore</option>
                                <option value="Luxury">Karachi</option>
                                <option value="Sleeper">Multan</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="" class="col-sm-3 col-form-label fw-bold">Route<span class="text-danger me-1">*</span></label>
                        <div class="col-sm-9 d-flex align-items-center">
                            <span class="me-2"><i class='bx bx-refresh fs-5'></i></span>
                            <select id="" class="form-select select2" name="departure_name" style="width: 100%;">
                                
                                <optgroup label="06:00 - 08:00">
                                    <option value="Faisalabad - To - Lahore">Faisalabad - To - Lahore</option>
                                </optgroup>
                                
                                <optgroup label="06:00 - 08:00">
                                    <option value="Lahore - To - Karachi">Lahore - To - Karachi</option>
                                </optgroup>
                                
                                <optgroup label="06:00 - 08:00">
                                    <option value="Karachi - To - Faisalabad">Karachi - To - Faisalabad</option>
                                </optgroup>
                                
                                <optgroup label="06:00 - 08:00">
                                    <option value="Multan - To - Hafizabad">Multan - To - Hafizabad</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            Driver <span class="text-danger me-1"></span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-user-pin'></i></span>
                                <input type="text" class="form-control" name="driver_name" placeholder="Enter Driver Name"
                                    value="{{ old('driver_name') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            Driver Phone <span class="text-danger me-1"></span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-phone'></i></span>
                                <input type="text" class="form-control" name="driver_phone" placeholder="Enter Driver Phone"
                                    value="{{ old('driver_phone') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            Hostess <span class="text-danger me-1"></span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-user-pin'></i></span>
                                <input type="text" class="form-control" name="hostess_name" placeholder="Enter Hostess Name"
                                    value="{{ old('hostess_name') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            Hostess Phone <span class="text-danger me-1"></span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-phone'></i></span>
                                <input type="text" class="form-control" name="hostess_phone" placeholder="Enter Hostess Phone"
                                    value="{{ old('hostess_phone') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            Note <span class="text-danger me-1"></span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <!--<span class="input-group-text"><i class='bx bx-phone'></i></span>-->
                                <textarea class="form-control" rows="5" name="note">{{ old('hostess_phone') }}</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <label class="col-sm-3 col-form-label"></label>
                        <div class="col-sm-9">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" class="btn btn-primary px-4 submit-btn">Update</button>
                                <button type="submit" class="btn btn-primary px-4 submit-btn">Update & List</button>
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
