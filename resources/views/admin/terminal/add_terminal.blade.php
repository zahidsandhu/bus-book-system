@extends('layouts.admin_app')
@section('content')
@section('title', 'Add | Terminal')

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

.stop-container {
    border: 1px solid #dee2e6;
    border-radius: 5px;
    padding: 15px;
    margin-bottom: 15px;
    background-color: #f8f9fa;
}
.stop-header {
    font-weight: bold;
    color: #495057;
    margin-bottom: 10px;
}

.stop-tags + div.tagsinput input {
    width: 150px !important;
}
.city_terminal + div.tagsinput input {
    width: 100% !important;
}

.tagsinput{
    width:100% !important;
}

</style>

<link rel="stylesheet" href="{{ asset('assets/js/jquery-tags-input/jquery.tagsinput.min.css') }}">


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
                <li class="breadcrumb-item active" aria-current="page">Add Terminal</li>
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
                <h5 class="mb-4">Add Terminal Here</h5>
                <form action="{{ route('admin.add..or.update.terminal', base64_encode(0)) }}" method="post">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-12 col-lg-12 text-center">
                            All <span class="text-danger">(*)</span> fields are required.
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12 col-lg-6">
                            <label class="col-form-label fw-bold">
                                City From <span class="text-danger me-1">*</span>
                            </label>
                            <div class="">
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-terminal'></i></span>
                                    <input type="text" class="form-control" name="city_name" value="{{ old('city_name') }}" placeholder="Enter City From ( Faisalabad )">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-lg-6">
                            <label class="col-form-label fw-bold">
                                City To <span class="text-danger me-1">*</span>
                            </label>
                            <div class="">
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-terminal'></i></span>
                                    <input type="text" class="form-control" name="to_city_name" value="{{ old('to_city_name') }}" placeholder="Enter City To ( Lahore )">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12 col-lg-12">
                            <label class="col-form-label fw-bold">
                                Terminal Name <span class="text-danger me-1">*</span>
                            </label>
                            <div class="">
                                <div class="input-group">
                                    <input type="text" class="form-control city_terminal" name="city_terminal" placeholder="Enter Terminal Name ( D-Ground )"
                                        value="{{ old('city_terminal') }}">
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                    <div id="stops-container"></div>
                    
                    <div class="row">
                        <!--<label class="col-sm-3 col-form-label fw-bold"></label>-->
                        <div class="col-sm-12">
                            
                            <button type="button" id="add-stop-btn" class="form-control btn btn-success mb-2 d-none">Add Stop</button>
                            
                            <div class="d-flex justify-content-end gap-3">
                                <button type="submit" name="submit_button" value="admin.add.terminal.view" class="btn btn-primary px-4 submit-btn">Save</button>
                                <button type="submit" name="submit_button" value="admin.terminal.list.view" class="btn btn-primary px-4 submit-btn">Save & List</button>
                            </div>
                        </div>
                    </div>
                </from>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('assets/js/jquery-tags-input/jquery.tagsinput.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery-tags-input/tags-input.js') }}"></script>


<script>
// =============================================================================Loading Image code Start 
document.querySelectorAll('.submit-btn').forEach(function(button) {
    button.addEventListener('click', function () {
        document.getElementById('loader').style.display = 'block';
    });
});

// =============================================================================Loading Image code End
</script>

<script>

    // Initialize terminal tagsinput once on page load
    var index = 0;
    
    $('input[name=city_terminal]').tagsInput({
        'defaultText':'Add a terminal',
        'onAddTag': function(tag) {
            console.log("Added terminal: " + tag);
            addStopFieldForTerminal(tag);
        },
        'onRemoveTag': function(tag) {
            console.log("Removed terminal: " + tag);
            removeStopFieldForTerminal(tag);
            index--;
        }
    });

    // On page load, agar terminals already hain, unke liye stops fields add karen
    var terminalsStr = $('input[name=city_terminal]').val();
    var terminals = terminalsStr ? terminalsStr.split(',') : [];
    
    terminals.forEach(function(terminal) {
        addStopFieldForTerminal(terminal);
    });

    // Functions to add/remove stop fields
    function addStopFieldForTerminal(terminal) {
        // Check if stop field already exists for this terminal
        if ($('#stops-container').find(`.stop-container[data-terminal="${terminal}"]`).length > 0) {
            return; // already exists, do nothing
        }

        var stopHtml = `
            <div class="stop-container" data-terminal="${terminal}">
                <input type="hidden" name="terminal_update_id[]" value="0">
                <div class="stop-header">Stops for: ${terminal}</div>
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <label class="form-label">Terminal Name</label>
                        <input type="text" class="form-control" name="terminal_name[]" value="${terminal}" readonly>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Stop Names</label>
                        <input type="text" class="form-control stop-tags" name="stop_name_${index}" placeholder="Enter Stop Names">
                        <input type="hidden" name="stop_update" value="0">
                    </div>
                </div>
            </div>
        `;

        $('#stops-container').append(stopHtml);

        // Initialize tagsInput for the new stop-tags input
        var $newStopInput = $('#stops-container').find(`.stop-container[data-terminal="${terminal}"] .stop-tags`);
        $newStopInput.tagsInput({
            'defaultText':'Add a stop'
        });
        
        index++;
    }

    function removeStopFieldForTerminal(terminal) {
        $('#stops-container').find(`.stop-container[data-terminal="${terminal}"]`).remove();
    }



</script>

@endsection
