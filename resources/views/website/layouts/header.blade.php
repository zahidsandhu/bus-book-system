<div class="top-bar text-center py-1 bg-light text-theme">
    Book Your Tickets Now! Call UAN: 041-111-737-737 
 </div>
 
 <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="#">
        <img src="{{ asset('website_assets/assets/img/logo 1.png') }}" alt="Logo"/>
      </a>
      <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('website.home.view') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('website.service.view') }}">Our Services</a></li>
          
          
            <li class="nav-item">
                @if(session()->has('user_auth') && session('user_auth')->type == 'user')
                    <a class="nav-link" href="{{ route('website.booking.view') }}">Book your Ticket</a>
                @endif
            </li>
          
          
          <li class="nav-item"><a class="nav-link" href="{{ route('website.about.view') }}">About us</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('website.contact.us.view') }}">Contact us</a></li>
          
          @if(!session()->has('user_auth'))
            <li class="nav-item"><a class="nav-link" href="{{ route('website.login.view') }}">Login</a></li>
          @endif
        </ul>
        <span class="navbar-text ms-lg-3 bg-light text-theme h4 p-2 rounded uan-number">
          UAN: 041 111 737 737
        </span>
      </div>
    </div>
  </nav>