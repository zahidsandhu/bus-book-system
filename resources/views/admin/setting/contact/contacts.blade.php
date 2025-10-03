@extends('layouts.admin_app')
@section('content')
@section('title', 'Add & Update | Contacts')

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
    <div class="breadcrumb-title pe-3">Contacts</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Add & Update Contact</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">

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
                <h5 class="mb-4">Add & Update Contacts Here</h5>
            
                <form action="{{ route('admin.add.update.contact.action.method',$contactus?->id ?? 0 ) }}" method="post">
                    @csrf
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            Phone  <span class="text-danger me-1 ">*</span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-phone-call'></i></span>
                                <input type="text" class="form-control" name="phone" placeholder="Enter Phone Number"
                                    value="{{$contactus->phone ?? old('phone') }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Email <span class="text-danger me-1"></span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-envelope'></i></span>
                                <input type="text" class="form-control" name="email"
                                    placeholder="example@gmail.com" value="{{ $contactus->email ?? old('email') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Website Address <span class="text-danger me-1"></span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-world'></i></span>
                                <input type="text" class="form-control" name="web_address"
                                    placeholder="www.example.com" value="{{ $contactus->web_address ?? old('web_address') }}">
                            </div>
                        </div>
                    </div>
                    
                    
                    

                    <div class="row">
                        <label class="col-sm-3 col-form-label fw-bold"></label>
                        <div class="col-sm-9">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" name="submit_button" value="" class="btn btn-primary px-4 submit-btn">Save & Update</button>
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
