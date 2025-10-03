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

.bulb-icon {
    font-size: 15px; 
    color: grey;
    transition: color 0.5s, text-shadow 0.5s;
    cursor: pointer;
}

.bulb-icon.active {
    color: #FFD700; /* bright yellow */
    text-shadow: 0 0 10px #FFD700, 0 0 20px #FFA500;
    transform: scale(1.3); /* zoom in */
    animation: pulse 1.2s infinite alternate;
}

@keyframes pulse {
    from {
        transform: scale(1.1);
    }
    to {
        transform: scale(1.4);
    }
}

.bulb-off {
    color: grey;
    text-shadow: none;
}

.bulb-on {
    color: #FFD700; 
    text-shadow: 0 0 10px #FFD700, 0 0 20px #FFA500, 0 0 30px #FFF176;
    animation: glowPulse 1.2s infinite alternate;
}

@keyframes glowPulse {
    from {
        text-shadow: 0 0 5px #FFD700, 0 0 10px #FFA500, 0 0 15px #FFF176;
    }
    to {
        text-shadow: 0 0 15px #FFD700, 0 0 30px #FFA500, 0 0 45px #FFF176;
    }
}


</style>

<div id="loader" style="display: none;">
    <img class="loading-img" src="{{ asset('assets/loader.gif') }}" alt="Loading...">
</div>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Booking</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Advance Booking</li>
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
                <h5 class="mb-4">Manage Advance Booking Here</h5>
            
                <form action="" method="post">
                    @csrf
                
                    <div class="row mb-3">
                        <label for="input53" class="col-sm-3 col-form-label fw-bold">Advance Booking</label>
                        <div class="col-sm-9 d-flex align-items-center">
                            <div class="form-check me-2">
                                <input class="form-check-input" type="radio" checked name="booking_on_off" value="on" id="on" style="border: 1px solid black;">
                                <label class="form-check-label" for="on">
                                    On <i class="lni lni-bulb bulb-icon" id="onBulb"></i>
                                </label>
                            </div>
                            <div class="form-check me-2">
                                <input class="form-check-input" type="radio" name="booking_on_off" value="off" id="off" style="border: 1px solid black;">
                                <label class="form-check-label" for="off">
                                    Off <i class="lni lni-bulb bulb-icon" id="offBulb"></i>
                                </label>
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

$(document).ready(function () {
    function toggleBulbs() {
        if ($("#on").is(":checked")) {
            $("#onBulb").addClass("bulb-on active").removeClass("bulb-off");
            $("#offBulb").addClass("bulb-off").removeClass("bulb-on active");
        } else {
            $("#onBulb").addClass("bulb-off").removeClass("bulb-on active");
            $("#offBulb").addClass("bulb-on active").removeClass("bulb-off");
        }
    }

    // Run on load
    toggleBulbs();

    // Run on change
    $("input[name='booking_on_off']").on("change", function () {
        toggleBulbs();
        $(this).toggleClass("active"); // <-- yahan add kar diya
    });
});

</script>
@endsection
