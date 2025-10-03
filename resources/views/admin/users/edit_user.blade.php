@extends('layouts.admin_app')
@section('content')
@section('title', 'Edit | User')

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

    .box-shadow {
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    }

    .loading-img {
        width: 200px;
        height: auto;
    }
</style>

<div id="loader" style="display: none;">
    <img class="loading-img" src="{{ asset('assets/loader.gif') }}" alt="Loading...">
</div>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">User</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Edit User</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="text-end mb-2">
            <a href="{{ route('admin.user.list.view') }}" class="btn btn-primary btn-sm box-shadow">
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
                <h5 class="mb-4">Edit User Here</h5>
                <form action="{{ route('save.update.user.and.admin.user.action', base64_encode($user_detail?->id)) }}"
                    method="post">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="type" value="{{ base64_encode($user_detail?->type) }}">
                    <div class="row mb-3">
                        <div class="col-12 col-lg-12 text-center">
                            All <span class="text-danger">(*)</span> fields are required.
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="" class="col-sm-3 col-form-label fw-bold">
                            Terminal Name <span class="text-danger me-1">*</span>
                        </label>
                        <div class="col-sm-9 d-flex align-items-center">
                            <input type="hidden" name="terminal_id" id="terminal_id"
                                value="{{ $user_detail->terminal_id }}">
                            <span class="me-2"><i class='bx bx-refresh fs-5'></i></span>
                            <select id="departure" class="form-select select2" name="city_terminal" required
                                style="width: 100%;">
                                <option selected disabled>Select Terminal</option>
                                @foreach ($terminal_list as $value)
                                    @if (count($value->terminalStop) > 0)
                                        @foreach ($value->terminalStop as $val)
                                            <option data-terminalid="{{ $value->id }}" value="{{ $val->id }}"
                                                {{ $user_detail->terminal_id == $value->id && $user_detail->city_terminal == $val->id ? 'selected' : '' }}>
                                                {{ $value->terminal_name }} ( {{ $val->city_terminal_name }} )
                                            </option>
                                        @endforeach
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <script>
                        $(document).ready(function() {
                            function updateTerminalId() {
                                let terminalId = $('#departure option:selected').data('terminalid');
                                $('#terminal_id').val(terminalId);
                            }
                            updateTerminalId();
                            $('#departure').on('change', function() {
                                updateTerminalId();
                            });
                        });
                    </script>

                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            User Name <span class="text-danger me-1">*</span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-user'></i></span>
                                <input type="text" class="form-control" name="username" placeholder="Enter User Name"
                                    value="{{ $user_detail?->username }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            Phone No <span class="text-danger me-1">*</span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-microphone'></i></span>
                                <input type="text" class="form-control" name="phone_no" id="phone_no"
                                    placeholder="03XXXXXXXXX" value="{{ $user_detail?->phone_no }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            CNIC No <span class="text-danger me-1">*</span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-id-card'></i></span>
                                <input type="text" class="form-control" name="cnic_no" id="cnic_no"
                                    placeholder="xxxxx-xxxxxxx-x" value="{{ $user_detail?->cnic_no }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">Email Address</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-envelope'></i></span>
                                <input type="email" class="form-control" name="email"
                                    placeholder="Enter Email Address" value="{{ $user_detail?->email }}">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label fw-bold">
                            Password <span class="text-danger me-1">*</span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class='bx bx-lock-open'></i></span>
                                <input type="password" class="form-control" placeholder="Enter Password"
                                    id="password-field" name="password" value="{{ $user_detail?->password }}">
                                <span class="input-group-text">
                                    <i class="bx bx-show toggle-password" style="cursor: pointer;"
                                        toggle="#password-field"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="input53" class="col-sm-3 col-form-label fw-bold">Gender</label>
                        <div class="col-sm-9 d-flex align-items-center">
                            <div class="form-check me-2">
                                <input {{ $user_detail?->gender == 'male' ? 'checked' : '' }} class="form-check-input"
                                    type="radio" name="gender" value="male" id="male"
                                    style="border: 1px solid black;">
                                <label class="form-check-label" for="male">Male <i
                                        class="bx bx-male"></i></label>
                            </div>
                            <div class="form-check">
                                <input {{ $user_detail?->gender == 'female' ? 'checked' : '' }}
                                    class="form-check-input" type="radio" name="gender" value="female"
                                    id="female" style="border: 1px solid black;">
                                <label class="form-check-label" for="female">Female <i
                                        class="bx bx-female"></i></label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label fw-bold"></label>
                        <div class="col-sm-9">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" name="submit_button" value="admin.edit.user.view"
                                    class="btn btn-primary px-4 submit-btn">Update</button>
                                <button type="submit" name="submit_button" value="admin.user.list.view"
                                    class="btn btn-primary px-4 submit-btn">Update & List</button>
                            </div>
                        </div>
                    </div>
                    </from>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/jquery.mask.min.js') }}"></script>
<script>
    // =============================================================================Loading Image code Start
    document.querySelectorAll('.submit-btn').forEach(function(button) {
        button.addEventListener('click', function() {
            document.getElementById('loader').style.display = 'block';
        });
    });

    // =============================================================================Loading Image code End

    $(document).ready(function() {
        // Phone number mask
        $('#phone_no').mask('+92 000 0000000', {
            placeholder: '+92 ___ _______'
        });

        // CNIC number mask
        $('#cnic_no').mask('00000-0000000-0', {
            placeholder: '_____-_______-_'
        });

        // Prevent entering anything except digits and allowed format
        $('#phone_no').on('keypress', function(e) {
            if (!/[0-9]/.test(String.fromCharCode(e.which))) {
                e.preventDefault();
            }
        });

        $('#cnic_no').on('keypress', function(e) {
            if (!/[0-9]/.test(String.fromCharCode(e.which))) {
                e.preventDefault();
            }
        });
    });

    $(document).ready(function() {
        $(".toggle-password").click(function() {
            let input = $($(this).attr("toggle"));
            let icon = $(this);

            if (input.attr("type") === "password") {
                input.attr("type", "text");
                icon.removeClass("bx-show").addClass("bx-hide");
            } else {
                input.attr("type", "password");
                icon.removeClass("bx-hide").addClass("bx-show");
            }
        });
    });
</script>
@endsection
