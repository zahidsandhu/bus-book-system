@extends('website.website_app')
@section('content')
@section('home_page', 'active')
@section('title', 'Services')

<section class="box-blue">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
           <div class="search-card-box ticket-page">
            <div class="card p-3 shadow-sm mt-4">
            <div class="row g-2 align-items-center">
              <div class="col-md">
                <label class="theme-label">To</label>
                <select class="form-select">
                  <option>To</option>
                  <option>Lahore</option>
                  <option>Islamabad</option>
                </select>
              </div>
              <div class="col-md">
                <label class="theme-label">From</label>
                <select class="form-select">
                  <option>From</option>
                  <option>Islamabad</option>
                  <option>Karachi</option>
                </select>
              </div>
              <div class="col-md">
                <label class="theme-label">Date</label>
                <input type="date" class="form-control" placeholder="Choose a date">
              </div>
              <div class="col-md">
                <label class="theme-label">Passengers</label>
                <select class="form-select">
  
                  <option>1</option>
                  <option>2</option>
                </select>
              </div>
              <div class="col-md-auto">
                  <label class="theme-label">&nbsp;</label>
                <button class="btn text-light bg-blue px-4 mt-4"><i class="bi bi-search"></i></button>
              </div>
            </div>
          </div>
          </div>
      </div>
    </div>
  </div>
</section>

<section class="widgets py-5 bg-light">
  <div class="container">
    <div class="row g-4">
      <!-- Widget 1 -->
      <div class="col-12">
        <a href="#" class="card widget-card h-100 text-center border-0 p-4">
         <div class="d-flex">
           <div class="mb-3">
           <i class="bi bi-bus-front"></i>
          </div>
         <div class="info">
           <h4 class="fw-bold mb-1 text-primary">Executive Class</h4>
          <p class="location mb-0"><strong>FSD-LHR</strong> <span class="d-inline ms-3 text-muted">01:00 PM</span></p>
           <p class="text-muted mb-0">
           Refereshments | Movies & Entertainment | Max 30Kg per seat
          </p>
         </div>
         <div class="price">
           
          <p class="text-muted mb-0">
          477
          </p>
          <h3>399</h3>
         </div>
        </div>
      </a>
      </div>
     <div class="col-12">
        <a href="#" class="card widget-card h-100 text-center border-0 p-4">
         <div class="d-flex">
           <div class="mb-3">
           <i class="bi bi-bus-front"></i>
          </div>
         <div class="info">
           <h4 class="fw-bold mb-1 text-primary">Executive Class</h4>
          <p class="location mb-0"><strong>FSD-LHR</strong> <span class="d-inline ms-3 text-muted">01:00 PM</span></p>
           <p class="text-muted mb-0">
           Refereshments | Movies & Entertainment | Max 30Kg per seat
          </p>
         </div>
         <div class="price">
           
          <p class="text-muted mb-0">
          477
          </p>
          <h3>399</h3>
         </div>
        </div>
      </a>
      </div>
        <div class="col-12">
        <a href="#" class="card widget-card h-100 text-center border-0 p-4">
         <div class="d-flex">
           <div class="mb-3">
           <i class="bi bi-bus-front"></i>
          </div>
         <div class="info">
           <h4 class="fw-bold mb-1 text-primary">Executive Class</h4>
          <p class="location mb-0"><strong>FSD-LHR</strong> <span class="d-inline ms-3 text-muted">01:00 PM</span></p>
           <p class="text-muted mb-0">
           Refereshments | Movies & Entertainment | Max 30Kg per seat
          </p>
         </div>
         <div class="price">
           
          <p class="text-muted mb-0">
          477
          </p>
          <h3>399</h3>
         </div>
        </div>
      </a>
      </div>
        <div class="col-12">
        <a href="#" class="card widget-card h-100 text-center border-0 p-4">
         <div class="d-flex">
           <div class="mb-3">
           <i class="bi bi-bus-front"></i>
          </div>
         <div class="info">
           <h4 class="fw-bold mb-1 text-primary">Executive Class</h4>
          <p class="location mb-0"><strong>FSD-LHR</strong> <span class="d-inline ms-3 text-muted">01:00 PM</span></p>
           <p class="text-muted mb-0">
           Refereshments | Movies & Entertainment | Max 30Kg per seat
          </p>
         </div>
         <div class="price">
           
          <p class="text-muted mb-0">
          477
          </p>
          <h3>399</h3>
         </div>
        </div>
      </a>
      </div>
        <div class="col-12">
        <a href="#" class="card widget-card h-100 text-center border-0 p-4">
         <div class="d-flex">
           <div class="mb-3">
           <i class="bi bi-bus-front"></i>
          </div>
         <div class="info">
           <h4 class="fw-bold mb-1 text-primary">Executive Class</h4>
          <p class="location mb-0"><strong>FSD-LHR</strong> <span class="d-inline ms-3 text-muted">01:00 PM</span></p>
           <p class="text-muted mb-0">
           Refereshments | Movies & Entertainment | Max 30Kg per seat
          </p>
         </div>
         <div class="price">
           
          <p class="text-muted mb-0">
          477
          </p>
          <h3>399</h3>
         </div>
        </div>
      </a>
      </div>
    </div>
  </div>
</section>
  
@endsection
