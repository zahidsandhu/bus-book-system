<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{ asset('assets/images/bashir-sons.png') }}" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text">Bashir Sons</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('admin_user.dashboard.view') }}" class="">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>

        <li class="menu-label">Elements</li>

        <li>
            <a href="{{ route('admin_user.create.booking.view') }}" class="">
                <div class="parent-icon"><i class='bx bx-message-add'></i>
                </div>
                <div class="menu-title">Create Booking</div>
            </a>
        </li>
        
        <li class="d-none">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-user-plus'></i>
                </div>
                <div class="menu-title">Users</div>
            </a>
            <ul>
                <li>
                    <a href=""><i class='bx bx-radio-circle'></i>list</a>
                </li>
            </ul>
        </li>




        <li>
            <a href="javascript;">
                <div class="parent-icon"><i class="bx bx-power-off"></i>
                </div>
                <div class="menu-title">Logout</div>
            </a>
        </li>
    </ul>
    <!--end navigation-->
</div>
