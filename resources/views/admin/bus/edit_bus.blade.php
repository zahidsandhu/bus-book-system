@extends('layouts.admin_app')
@section('content')
@section('title', 'Edit | Bus')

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
    <div class="breadcrumb-title pe-3">Bus</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Edit Bus</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">

        <div class="text-end mb-2">
            <a href="{{ route('admin.bus.list.view') }}" class="btn btn-primary btn-sm">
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
                <h5 class="mb-4">Update Bus Here</h5>
                <form action="{{ route('admin.edit.store.bus', base64_encode($bus_detail?->id)) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-12 col-lg-12 text-center">
                            All <span class="text-danger">(*)</span> fields are required.
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            Bus Name <span class="text-danger me-1">*</span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-bus'></i></span>
                                <input type="text" class="form-control" name="bus_name" placeholder="Enter Bus Name"
                                    value="{{ $bus_detail?->bus_name }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Bus No. <span class="text-danger me-1">*</span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-credit-card-front'></i></span>
                                <input type="text" class="form-control" name="bus_no"
                                    placeholder="FSD-0000" value="{{ $bus_detail?->bus_no }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">UAN No. <span class="text-danger me-1"></span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-phone-incoming'></i></span>
                                <input type="text" class="form-control" name="uan_no"
                                    placeholder="UAN 000 000 000 000" value="{{ $bus_detail?->uan_no }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Seats <span class="text-danger me-1">*</span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-chair'></i></span>
                                <input type="number" class="form-control" name="seats"
                                    placeholder="Enter Seats" value="{{ $bus_detail?->seats }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="" class="col-sm-3 col-form-label fw-bold">Type <span class="text-danger me-1"></span></label>
                        <div class="col-sm-9 d-flex align-items-center">
                            <span class="me-2"><i class='bx bx-wind fs-5'></i></span>
                            <select id="" class="form-select select2" name="type" style="width: 100%;">
                                <option {{ ($bus_detail?->type == 'AC') ? 'selected' : '' }} value="AC">AC</option>
                                <option {{ ($bus_detail?->type == 'Non-AC') ? 'selected' : '' }} value="Non-AC">Non-AC</option>
                                <option {{ ($bus_detail?->type == 'Luxury') ? 'selected' : '' }} value="Luxury">Luxury</option>
                                <option {{ ($bus_detail?->type == 'Sleeper') ? 'selected' : '' }} value="Sleeper">Sleeper</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <label class="col-sm-3 col-form-label fw-bold"></label>
                        <div class="col-sm-9">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" name="submit_button" value="admin.edit.bus.view" class="btn btn-primary px-4 submit-btn">Update</button>
                                <button type="submit" name="submit_button" value="admin.bus.list.view" class="btn btn-primary px-4 submit-btn">Update & List</button>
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
