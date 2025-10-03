@extends('layouts.admin_app')
@section('content')
@section('title', 'Edit | Notes')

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
    <div class="breadcrumb-title pe-3">Notes</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Edit Notes</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="text-end mb-2">
            <a href="{{ route('admin.note.list.view') }}" class="btn btn-primary btn-sm box-shadow">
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
                <h5 class="mb-4">Edit Notes Here</h5>
                <form action="{{route('admin.notes.save.update.action',$notes_detail->id)}}" method="post">
                    @csrf
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            Note <span class="text-danger me-1"></span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-edit-alt'></i></span>
                                <textarea rows="5" class="form-control" id="note" name="note" placeholder="Write Notes here">{{$notes_detail->note}}</textarea>
                            </div>
                            <small id="wordCount" class="text-muted d-block text-end mt-1">200 words only</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <label class="col-sm-3 col-form-label fw-bold"></label>
                        <div class="col-sm-9">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" name="submit_button" value="admin.edit.note.view" class="btn btn-primary px-4 submit-btn">Update</button>
                                <button type="submit" name="submit_button" value="admin.note.list.view" class="btn btn-primary px-4 submit-btn">Update & List</button>
                            </div>
                        </div>
                    </div>
                    </from>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    const maxWords = 200;

    function getWordCount(text) {
        text = text.trim();
        return text.length > 0 ? text.split(/\s+/).length : 0;
    }

    function updateCounter(textarea) {
        let text = textarea.val();
        let count = getWordCount(text);
        let remaining = maxWords - count;

        if (remaining > 0) {
            $("#wordCount").text(remaining + " words left");
            textarea.css("border", "");
        } else {
            $("#wordCount").text("0 words left");
            textarea.css("border", "2px solid red");
        }
    }

    // Prevent typing after limit
    $("#note").on("keydown", function (e) {
        let text = $(this).val();
        let count = getWordCount(text);

        // Allow backspace, delete, arrows even after limit
        let allowedKeys = [8, 46, 37, 38, 39, 40]; 

        if (count >= maxWords && !allowedKeys.includes(e.keyCode)) {
            e.preventDefault(); // block typing
        }
    });

    // Prevent pasting over limit
    $("#note").on("paste", function (e) {
        let text = $(this).val();
        let count = getWordCount(text);

        if (count >= maxWords) {
            e.preventDefault(); // block paste
        } else {
            // allow paste but trim if it exceeds
            let clipboardData = (e.originalEvent || e).clipboardData.getData('text');
            let newCount = getWordCount(text + " " + clipboardData);

            if (newCount > maxWords) {
                e.preventDefault();
                let allowedWords = (text + " " + clipboardData).trim().split(/\s+/).slice(0, maxWords).join(" ");
                $(this).val(allowedWords);
            }
        }
    });

    // Update counter on every change
    $("#note").on("input", function () {
        updateCounter($(this));
    });

    // Initial text
    $("#wordCount").text(maxWords + " words only");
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
