<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ticket Receipt</title>
  <link rel="icon" href="{{ asset('assets/images/favicon-32x32.png') }}" type="image/png">
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">
  <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
  <style>
    body {
      background-color: #000;
      font-family: 'Georgia', serif;
      color: #000;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      padding: 15px;
    }
    .ticket {
      background-color: #fff;
      padding: 15px 25px;
      width: 320px;
      box-shadow: 0 0 10px rgba(0,0,0,0.5);
      font-size: 14px;
      line-height: 1.3;
      letter-spacing: 0.02em;
      user-select: none;
      border-radius: 4px;
    }
    
    .ticket-btns {
      background-color: #fff;
      padding: 15px 25px;
      width: 320px;
      box-shadow: 0 0 10px rgba(0,0,0,0.5);
      /*font-size: 14px;*/
      line-height: 1.3;
      letter-spacing: 0.02em;
      /*user-select: none;*/
      /*border-radius: 4px;*/
    }
    
    .title {
      font-weight: 700;
      font-size: 18px;
      text-align: center;
      margin-bottom: 3px;
      font-family: 'Times New Roman', serif;
    }
    .subtitle {
      text-align: center;
      margin-bottom: 8px;
      font-size: 14px;
      font-family: 'Times New Roman', serif;
      font-weight: 400;
    }
    .bold-center {
      font-weight: 700;
      text-align: center;
      letter-spacing: 0.04em;
    }
    .info-bold {
      font-weight: 700;
    }
    .d-flex-space {
      display: flex;
      justify-content: space-between;
      margin-top: 5px;
      margin-bottom: 2px;
      font-family: 'Times New Roman', serif;
    }
    .small-text {
      font-size: 12px;
      line-height: 1.1;
      font-family: Arial, sans-serif;
    }
    .footer-text {
      font-size: 13px;
      text-align: center;
      margin-top: 15px;
      font-family: Arial, sans-serif;
      line-height: 1.2;
    }
    .footer-text strong {
      font-size: 15px;
      letter-spacing: 0.03em;
    }
    .arabic-text {
      font-family: 'Tahoma', sans-serif;
      font-size: 15px;
      direction: rtl;
      text-align: center;
      margin-top: 12px;
      line-height: 1.2;
    }
    
.print-btn{
    margin-bottom:5px;
}
.go-back-btn{
    margin-bottom:5px;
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
    
    
    
  <div class="ticket row">
      
    <div class="col-12 col-lg-12 text-center">
            <a href="{{ url()->previous() }}" class="btn btn-info btn-sm  go-back-btn me-2">
                <i class="bx bx-left-arrow-circle me-1"></i>Go Back</a>
                
            <button class="btn btn-primary btn-sm print-btn" onclick="window.print()">
                <i class="bx bx-printer me-1"></i>Print</button>
            
    </div>  
      
      
    <!--<div class="col-12 col-lg-12">-->
    <div class="title">BS/Niazi</div>
    <div class="subtitle">Daewoo Bus Service</div>
    <div class="bold-center">LHR-FSD 04:30 PM</div>
    <div class="bold-center mb-2">From LAHORE TO FAISALABAD</div>

    <div class="d-flex-space">
      <div>Original</div>
      <div class="info-bold">SEAT NO 30 (MALE)</div>
    </div>

    <div class="d-flex-space">
      <div>Sr# <span class="info-bold">25</span></div>
      <div>Fare <span class="info-bold">1000</span> Total <span class="info-bold">1000</span></div>
    </div>

    <div class="d-flex-space">
      <div>Name</div>
      <div class="info-bold">SHOAIB</div>
    </div>
    <div class="d-flex-space">
      <div>CNIC</div>
      <div class="info-bold">3310429876087</div>
    </div>
    <div class="d-flex-space mb-4">
      <div>Cell</div>
      <div class="info-bold">923</div>
    </div>

    <div>
      Prepared By <span class="info-bold">SHERI</span>
      <span style="float:right; font-size:13px;">8/2/2025 4:21 pm</span>
    </div>

    <div class="arabic-text">
      گاڑی روانگی ٹائم سے 15 منٹ پہلے تشریف لائیں شکریہ
    </div>

    <div class="footer-text mt-3">
      For Booking, Complaints & Suggestions<br />
      <strong>UAN: 041 111 737 737</strong><br />
      For Online Ticket Booking Please Visit<br />
      <a href="http://www.bashiransgroup.com" target="_blank" style="color: black; text-decoration: none;">www.bashiransgroup.com</a>
    </div>
    <!--</div>-->
  </div>
  
  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
