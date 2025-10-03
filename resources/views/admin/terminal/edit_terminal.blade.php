@extends('layouts.admin_app')
@section('content')
@section('title', 'Edit | Terminal')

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
div.tagsinput span.tag {
    background:blue!important;
    color:white!important;
}
</style>

<link rel="stylesheet" href="{{ asset('assets/js/jquery-tags-input/jquery.tagsinput.min.css') }}">
<script src="{{ asset('assets/js/jquery-tags-input/jquery.tagsinput.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery-tags-input/tags-input.js') }}"></script>


<div id="loader" style="display: none;">
    <img class="loading-img" src="{{ asset('assets/loader.gif') }}" alt="Loading...">
</div>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Terminal</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Edit Terminal</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">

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
                <h5 class="mb-4">Update Terminal Here</h5>
                <form action="{{ route('admin.add..or.update.terminal', base64_encode($terminal_detail?->id)) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-12 col-lg-12 text-center">
                            All <span class="text-danger">(*)</span> fields are required.
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            City Name <span class="text-danger me-1">*</span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-terminal'></i></span>
                                <input type="text" class="form-control" name="city_name" placeholder="Enter Terminal Name ( Faisalabad )"
                                    value="{{ $terminal_detail?->terminal_name }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                    @if(count($terminal_detail?->terminalStop) > 0)
                        @foreach($terminal_detail?->terminalStop as $value)
                        <div class="col-12 col-lg-12">
                            <label class="col-form-label fw-bold">
                                Terminal Name <span class="text-danger me-1">*</span>
                            </label>
                            <div class="">
                                <div class="input-group">
                                    <input type="text"  class="form-control" value="{{ $value?->city_terminal_name }}" name="terminal_name[]" placeholder="Enter Terminal Name ( D-Ground )">
                                </div>
                            </div>
                        </div>
                            @foreach($value->stops as $key => $stop)
                                <div class="col-12 col-lg-4">
                                   <label class="col-form-label fw-bold">
                                        Stop Name <span class="text-danger me-1">*</span>
                                    </label>
                                    <div class="">
                                        <div class="input-group">
                                            <input type="text"  class="form-control" value="{{$stop?->stop_name}}" name="stop_name_{{ $key }}" required placeholder="Enter Terminal Name ( D-Ground )">
                                            <input type="hidden" name="terminal_update_id[]" value="{{ $stop?->id }}">
                                        </div>
                                    </div>
                               </div>
                            @endforeach
                       @endforeach
                    @endif
                    </div>
                    <div class="row">
                        <!--<label class="col-sm-3 col-form-label fw-bold"></label>-->
                        <div class="col-sm-12">
                            <div class="d-flex justify-content-end gap-3">
                                <button type="submit" name="submit_button" value="admin.edit.terminal.view" class="btn btn-primary px-4 submit-btn">Update</button>
                                <button type="submit" name="submit_button" value="admin.terminal.list.view" class="btn btn-primary px-4 submit-btn">Update & List</button>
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
