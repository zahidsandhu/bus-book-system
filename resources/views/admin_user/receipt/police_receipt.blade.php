<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Police Receipt</title>
    <link rel="icon" href="{{ asset('assets/images/favicon-32x32.png') }}" type="image/png">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #fff;
        }

        .report-container {
            max-width: 850px;
            margin: auto;
            border: 1px solid #ccc;
            padding: 20px 25px;
        }

        .report-header {
            text-align: center;
            font-weight: bold;
            /*font-size: 1.5rem;*/
            font-size: 16px;
            margin-bottom: 0;
        }

        .report-subheading {
            text-align: center;
            margin-top: 0.1rem;
            font-weight: bold;
            /*font-size: 1.25rem;*/
            font-size: 16px;
            margin-bottom: 1.5rem;
        }

        .info-table td {
            padding: 0px 6px;
            /*font-weight: 600;*/
            vertical-align: middle;
        }

        .info-table .label {
            font-weight: 600;
            width: 110px;
        }

        table.data-table {
            width: 100%;
            font-size: 14px;
            border-collapse: collapse;
        }

        table.data-table thead th {
            border: 1px solid #000;
            padding: 6px 8px;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        table.data-table tbody td {
            border: 1px solid #000;
            padding: 4px 8px;
        }

        table.data-table tbody td.center {
            text-align: center;
        }

        table.data-table tbody td.right {
            text-align: right;
        }

        .total-row td {
            border: none;
            font-weight: 700;
        }

        .footer-row {
            margin-top: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            text-align: right;
        }

        /* Remove extra padding in table cells */
        .table-bordered th,
        .table-bordered td {
            border: 1px solid #000 !important;
        }
        
@media print {
    .print-btn{
        display:none;
    }
    .go-back-btn{
        display:none;
    }
}
    </style>
</head>

<body>
 

<div class="row mb-2" style="max-width:850px !important; margin: 0 auto;">
        <div class="col-12 col-lg-12">
            <button class="btn btn-primary btn-sm float-end print-btn" onclick="window.print()">
                <i class="bx bx-printer me-1"></i>Print</button>
            <a href="{{ url()->previous() }}" class="btn btn-info btn-sm float-end go-back-btn me-2">
                <i class="bx bx-left-arrow-circle me-1"></i>Go Back</a>
        </div>
    </div>
    
    <div class="report-container">
        <p class="report-header">B. S</p>
        <p class="report-subheading">Daewoo Bus Service</p>
        
        <div class="table-responsive">
            <table class="table info-table mb-3 ">
                <tbody>
                    <tr>
                        <td class="label">Route</td>
                        <td>GOJ-LHR</td>
                        <td class="label">Date:</td>
                        <td>2025-08-05</td>
                    </tr>
                    <tr>
                        <td class="label">Vehicle No.</td>
                        <td>1037 FDS 18</td>
                        <td class="label">Voucher No.</td>
                        <td>212,692</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="table-responsive">
            

        <table  class="table table-bordered data-table mb-1" style="font-size:11px;">
            <thead>
            <tr>
                    <th>From</th>
                    <th>Seat</th>
                    <th>Name</th>
                    <th>CNIC</th>
                    <th>Cell</th>
                    <th>Destination</th>
                </tr>
            </thead>
            <tbody id="passengerTableBody">
                <tr><td colspan="7">No data</td></tr>
            </tbody>
        </table>
        </div>
        <div class="d-flex justify-content-end">
            <p class="fw-bold me-2 mb-0">Total Pax</p>
            <p class="fw-bold mb-0"><span id="totalPax">0</span></p>
        </div>
    </div>

<!-- summary placeholders (make sure ids exist) -->
<!-- <span id="totalPax">0</span>
<span id="totalFare">0</span> -->

<script>
document.addEventListener('DOMContentLoaded', function () {
  // 1) Read from localStorage
  const raw = localStorage.getItem("reportData");
  if (!raw) {
    console.warn("No reportData found in localStorage");
    // optionally show message in UI
    return;
  }

  let response;
  try {
    response = JSON.parse(raw);
  } catch (err) {
    console.error("Invalid JSON in localStorage.reportData:", err);
    return;
  }

  console.log("reportData:", response);

  // 2) Get table body
  const tbody = document.getElementById("passengerTableBody");
  if (!tbody) {
    console.error("Element #passengerTableBody not found in DOM");
    return;
  }
  tbody.innerHTML = ""; // clear existing rows

  // 3) Build rows from booking_info_list
  const bookingList = Array.isArray(response.booking_info_list) ? response.booking_info_list : [];
  if (bookingList.length === 0) {
    tbody.insertAdjacentHTML('beforeend', '<tr><td colspan="7">No bookings found</td></tr>');
  } else {
    let totalPassengers = 0;
    let totalFare = 0;

    bookingList.forEach(booking => {
      const farePerSeat = Number(booking.fare_per_seat) || 0;
      const passengerName = booking.passenger_name || '';
      const cnic = booking.cnic_no || '';
      const phone = booking.phone_no || '';
      const seats = Array.isArray(booking.seat_bookings) ? booking.seat_bookings : [];

      seats.forEach(seat => {
        totalPassengers++;
        totalFare += farePerSeat;

        const seatNumber = seat.seat_number ?? '';
        const via = seat.city_terminal ?? '';
        const dest = seat.destination ?? '';
        const departure = seat.departure ?? '';

        const row = `
          <tr>
            <td>${escapeHtml(departure)}</td>           
            <td>${pad(seatNumber)}</td>          
            <td>${escapeHtml(passengerName)}</td>          
            <td>${escapeHtml(cnic)}</td>
            <td>${escapeHtml(phone)}</td>            
            <td>${escapeHtml(dest)}</td>
            
          </tr>
        `;
        tbody.insertAdjacentHTML("beforeend", row);
      });
    });

    // 4) Update totals (ensure these elements exist)
    const totalPaxEl = document.getElementById("totalPax");
    const totalFareEl = document.getElementById("totalFare");
    if (totalPaxEl) totalPaxEl.textContent = totalPassengers;
    if (totalFareEl) totalFareEl.textContent = totalFare.toLocaleString();
  }
});

// small helpers
function escapeHtml(str) {
  if (str === null || str === undefined) return '';
  return String(str).replace(/[&<>"']/g, function (m) {
    return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[m];
  });
}
function pad(num){
  if (num === null || num === undefined) return '';
  return String(num).padStart(2, '0');
}
</script>
       
        

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
