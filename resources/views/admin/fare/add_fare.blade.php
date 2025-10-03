@extends('layouts.admin_app')
@section('content')
@section('title', 'Add | Bus Fare')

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
                <h5 class="mb-4">Add Fare Here</h5>
                <form action="" method="post">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-12 col-lg-12 text-center">
                            All <span class="text-danger">(*)</span> fields are required.
                        </div>
                    </div>
                    <div class="row mb-3">
                        
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">Departure <span class="text-danger me-1">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-refresh'></i></span>
                                <input type="text" class="form-control" name="departure" value="{{ old('departure') }}">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">Destination <span class="text-danger me-1">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-refresh'></i></span>
                                <input type="text" class="form-control" name="destination" value="{{ old('destination') }}">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">Regular Price <span class="text-danger me-1">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-money'></i></span>
                                <input type="number" class="form-control" name="regular_price" value="{{ old('regular_price') }}">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <label class="col-form-label fw-bold">Discount Price <span class="text-danger me-1"></span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-money'></i></span>
                                <input type="number" class="form-control" name="discount_price" value="{{ old('discount_price') }}">
                            </div>
                        </div>
                        
                    </div>
                    
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="">
                                <button type="submit" name="submit_button" class="btn btn-primary px-4 submit-btn float-end">Save</button>
                                <button type="submit" name="submit_button" class="btn btn-primary px-4 submit-btn me-2 float-end">Save & List</button>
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
