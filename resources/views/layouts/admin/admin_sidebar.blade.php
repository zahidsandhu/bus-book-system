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
            <a href="{{ route('admin.dashboard.view') }}" class="">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>

        <li class="menu-label">Elements</li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-user-plus'></i>
                </div>
                <div class="menu-title">Users & Clients</div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.user.list.view') }}"><i class='bx bx-radio-circle'></i>Admin Employee list</a>
                </li>
                <li>
                    <a href="{{ route('admin.clients.lists.view') }}"><i class='bx bx-radio-circle'></i>User list</a>
                </li>
            </ul>
        </li>
        
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-bus'></i>
                </div>
                <div class="menu-title">Bus</div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.bus.list.view') }}"><i class='bx bx-radio-circle'></i>list</a>
                </li>
            </ul>
        </li>
        
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-user-pin'></i>
                </div>
                <div class="menu-title">Passenger</div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.passenger.list.view') }}"><i class='bx bx-radio-circle'></i>list</a>
                </li>
            </ul>
        </li>
        
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-file'></i>
                </div>
                <div class="menu-title">Report</div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.report.list.view') }}"><i class='bx bx-radio-circle'></i>list</a>
                </li>
            </ul>
        </li>
        
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-terminal'></i>
                </div>
                <div class="menu-title">Terminal</div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.terminal.list.view') }}"><i class='bx bx-radio-circle'></i>list</a>
                </li>
            </ul>
        </li>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-time'></i>
                </div>
                <div class="menu-title">Timetable</div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.timetable.list.view') }}"><i class='bx bx-radio-circle'></i>list</a>
                </li>
            </ul>
        </li>
        
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-refresh'></i>
                </div>
                <div class="menu-title">Route</div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.departure.list.view') }}"><i class='bx bx-radio-circle'></i>list</a>
                </li>
            </ul>
        </li>
        
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-certification'></i>
                </div>
                <div class="menu-title">Setting</div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.banner.list.view') }}"><i class='bx bx-radio-circle'></i>Banner list</a>
                </li>
                <li>
                    <a href="{{ route('admin.note.list.view') }}"><i class='bx bx-radio-circle'></i>Notes list</a>
                </li>
                <li>
                    <a href="{{ route('admin.add.update.contact.view') }}"><i class='bx bx-radio-circle'></i>Contact</a>
                </li>
                <li>
                    <a href="{{ route('admin.discount.list.view') }}"><i class='bx bx-radio-circle'></i>Discount list</a>
                </li>
                <li>
                    <a href="{{ route('admin.advance.booking.view') }}"><i class='bx bx-radio-circle'></i>Advance Booking</a>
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
