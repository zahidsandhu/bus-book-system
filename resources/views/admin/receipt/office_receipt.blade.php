<!DOCTYPE html>
<html lang="en">
<head>
  <title>Office Receipt</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="{{ asset('assets/images/favicon-32x32.png') }}" type="image/png">
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">
  <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
  
  <style scoped>
body {
    background-color: #f0f0f0;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 20px;
}

.report-container {
    background-color: white;
    border: 2px solid black;
    max-width: 800px;
    margin: 0 auto;
    padding: 0;
}

.report-header {
    text-align: center;
    padding: 10px 0;
    border-bottom: 1px solid black;
}

.report-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: bold;
}

.report-header h4 {
    margin: 5px 0 0 0;
    font-size: 14px;
    font-weight: bold;
}

.info-section {
    padding: 8px 15px;
    font-size: 11px;
}

.info-line {
    display: flex;
    justify-content: space-between;
    margin-bottom: 2px;
}

.passenger-table-container {
    padding: 0 15px;
}

.passenger-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 10px;
    margin: 0;
}

.passenger-table th,
.passenger-table td {
    border: 1px solid black;
    padding: 2px 4px;
    text-align: left;
}

.passenger-table th {
    background-color: #f8f8f8;
    font-weight: bold;
    text-align: center;
}

.passenger-table td:last-child,
.passenger-table th:last-child {
    text-align: right;
}

.summary-section {
    padding: 8px 15px;
    font-size: 11px;
    display: flex;
    justify-content: space-between;
}

.summary-left {
    width: 45%;
}

.summary-right {
    width: 45%;
}

.summary-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 11px;
}

.summary-table td {
    border: 1px solid #ccc;
    padding: 3px 5px;
    text-align: center;
}

.summary-right-table {
    width: 100%;
    font-size: 11px;
}

.summary-right-table td {
    padding: 1px 5px;
    text-align: right;
}

.summary-right-table td:first-child {
    text-align: left;
}

.balance-row {
    font-weight: bold;
    background-color: #f0f0f0;
}

.button-section {
    text-align: center;
    padding: 10px;
}

.go-button {
    background-color: #e6e6e6;
    border: 1px solid black;
    padding: 5px 20px;
    font-size: 11px;
}

@media (max-width: 768px) {
    .report-container {
        margin: 0 10px;
    }
    
    .passenger-table {
        font-size: 8px;
    }
    
    .passenger-table th,
    .passenger-table td {
        padding: 1px 2px;
    }
    
    .summary-section {
        flex-direction: column;
    }
    
    .summary-left,
    .summary-right {
        width: 100%;
        margin-bottom: 10px;
    }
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
<div class="row mb-2" style="max-width:800px !important; margin: 0 auto;">
        <div class="col-12 col-lg-12">
            <button class="btn btn-primary btn-sm float-end print-btn" onclick="window.print()">
                <i class="bx bx-printer me-1"></i>Print</button>
            <a href="{{ url()->previous() }}" class="btn btn-info btn-sm float-end go-back-btn me-2">
                <i class="bx bx-left-arrow-circle me-1"></i>Go Back</a>
        </div>
    </div>
<div class="report-container">
        <!-- Header -->
        <div class="report-header">
            <h3>B . S</h3>
            <h4>Daewoo Bus Service</h4>
        </div>
        
        <!-- Route and Vehicle Info Table -->
        <div class="info-section table-responsive">
            <table style="width: 100%; border-collapse: collapse; font-size: 11px;">
                <tr>
                    <td style="padding: 2px 0; font-size: 13px !important;" class="fw-bold">Route</td>
                    <td style="padding: 2px 0;">GOJ-LHR</td>
                    <td style="padding: 2px 0; text-align: right;">11:30 AM</td>
                    <td style="padding: 2px 0; text-align: right; width: 120px; font-size: 13px !important;" class="fw-bold">Date</td>
                    <td style="padding: 2px 0; text-align: right;">2025-08-05</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; font-size: 13px !important;" class="fw-bold">Vehicle No.</td>
                    <td style="padding: 2px 0;">1037 FD5-18</td>
                    <td style="padding: 2px 0; text-align: right; font-size: 12px !important;" class="fw-bold">ARV: 13:00 AM DEP: 11:30 AM</td>
                    <td style="padding: 2px 0; text-align: right; font-size: 13px !important;" class="fw-bold">Voucher No.</td>
                    <td style="padding: 2px 0; text-align: right;">212,650</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; font-size: 13px !important;" class="fw-bold">Driver</td>
                    <td style="padding: 2px 0;">DRIVER</td>
                    <td style="padding: 2px 0;"></td>
                    <td style="padding: 2px 0; text-align: right; font-size: 13px !important;" class="fw-bold">Host</td>
                    <td style="padding: 2px 0; text-align: right;">HOST</td>
                </tr>
            </table>
        </div>
        
        <!-- Passenger Table -->
        <div class="passenger-table-container table-responsive">
            <table class="passenger-table">
                <thead>
                    <tr>
                        <th>Seat Name</th>
                        <th>CNIC</th>
                        <th>Cell</th>
                        <th>Via</th>
                        <th>By</th>
                        <th>Dest.</th>
                        <th>Fare</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>01 HASSAN</td>
                        <td>35404-1585294-5</td>
                        <td>03345485295</td>
                        <td>ALSHWAT</td>
                        <td>BUS</td>
                        <td>100</td>
                        <td>1750</td>
                    </tr>
                    <tr>
                        <td>02 NOMI</td>
                        <td>35404-1585294-5</td>
                        <td>03345485295</td>
                        <td>ALSHWAT</td>
                        <td>BUS</td>
                        <td>100</td>
                        <td>1750</td>
                    </tr>
                    <tr>
                        <td>03 HAMZA</td>
                        <td>35404-1585294-5</td>
                        <td>03345485295</td>
                        <td>ALSHWAT</td>
                        <td>BUS</td>
                        <td>100</td>
                        <td>1750</td>
                    </tr>
                    <tr>
                        <td>04 SARIO</td>
                        <td>35404-1585294-5</td>
                        <td>03345485295</td>
                        <td>ALSHWAT</td>
                        <td>BUS</td>
                        <td>100</td>
                        <td>1750</td>
                    </tr>
                    <tr>
                        <td>17 AHSAN</td>
                        <td>35404-1585294-5</td>
                        <td>03345485295</td>
                        <td>ALSHWAT</td>
                        <td>BUS</td>
                        <td>100</td>
                        <td>1750</td>
                    </tr>
                    <tr>
                        <td>18 HONI</td>
                        <td>35404-1585294-5</td>
                        <td>03345485295</td>
                        <td>ALSHWAT</td>
                        <td>BUS</td>
                        <td>100</td>
                        <td>1750</td>
                    </tr>
                    <tr>
                        <td>19 LALA</td>
                        <td>35404-1585294-5</td>
                        <td>03345485295</td>
                        <td>ALSHWAT</td>
                        <td>BUS</td>
                        <td>100</td>
                        <td>1750</td>
                    </tr>
                    <tr>
                        <td>20 TARHAN</td>
                        <td>35404-1585294-5</td>
                        <td>03345485295</td>
                        <td>ALSHWAT</td>
                        <td>BUS</td>
                        <td>100</td>
                        <td>1750</td>
                    </tr>
                    <tr>
                        <td>21 AHMED</td>
                        <td>35404-1585294-5</td>
                        <td>03304048259</td>
                        <td>ALSHWAT</td>
                        <td>BUS</td>
                        <td>100</td>
                        <td>1750</td>
                    </tr>
                    <tr>
                        <td>22 AHSAN</td>
                        <td>35404-1585294-5</td>
                        <td>03304048259</td>
                        <td>ALSHWAT</td>
                        <td>BUS</td>
                        <td>100</td>
                        <td>1750</td>
                    </tr>
                    <tr>
                        <td>23 TARIQ</td>
                        <td>35204-3458294-3</td>
                        <td>03304048259</td>
                        <td>ALSHWAT</td>
                        <td>BUS</td>
                        <td>100</td>
                        <td>1750</td>
                    </tr>
                    <tr>
                        <td>24 SHOAIB</td>
                        <td>35204-3458294-3</td>
                        <td>03304048259</td>
                        <td>ALSHWAT</td>
                        <td>BUS</td>
                        <td>100</td>
                        <td>1750</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Summary Section -->
<!-- Summary Section -->
    <div class="summary-section table-responsive">
        <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
            <tr style="border-bottom:solid">
                <td style="padding: 4px 0; font-size: 13px !important;" class="fw-bold">Print By</td>
                <td style="padding: 4px 0; font-size: 13px !important;" class="fw-bold">ADNAN</td>
                <td colspan="3"></td>
                <td style="text-align: right; font-size: 13px !important;" class="fw-bold">Total Pax</td>
                <td style="text-align: right; font-weight: bold; font-size: 13px !important;">14</td>
                <td style="text-align: right; font-size: 13px !important;" class="fw-bold">Total Fare</td>
                <td style="text-align: right; font-weight: bold; font-size: 13px !important;" >17,500</td>
            </tr>
            <tr style="border-bottom:solid">
                <td colspan="7"></td>
                <td style="text-align: right; font-size: 13px !important;" class="fw-bold">Other Income</td>
                <td style="text-align: right; font-weight: bold;">0</td>
            </tr>
            <tr style="border-bottom:solid">
                <td style="font-weight:bold;">Adda</td>
                <td style="text-align:center;">0</td>
                <td style="font-weight:bold;">Hakri</td>
                <td style="text-align:center;">0</td>
                <td style="font-weight:bold;">Others</td>
                <td style="text-align:center;">0</td>
                <td></td>
                <td style="text-align:right; font-size: 13px !important;" class="fw-bold">Total Exp</td>
                <td style="text-align:right; font-weight:bold;">0</td>
            </tr>
            <tr>
                <td colspan="7"></td>
                <td style="text-align:right; border-bottom: solid; font-size: 13px !important;" class="fw-bold">Online</td>
                <td style="text-align:right; font-weight:bold; border-bottom: solid;">0</td>
            </tr>
            <tr style="font-weight:bold;">
                <td colspan="7"></td>
                <td style="text-align:right; border-bottom: solid;">Balance</td>
                <td style="text-align:right; font-weight:bold; border-bottom: solid;">17,500</td>
            </tr>
            <tr style="font-size:9px;">
                <td colspan="7"></td>
                <td style="text-align:right;">5-Aug-2025</td>
                <td style="text-align:right;">11:30 AM</td>
            </tr>
        </table>
    </div>
    
    <!-- Box Section (LHR top, GOJ + 14 bottom) -->
    <div style="display: flex; justify-content: center; margin-top: 0px;" class="pb-3">
        <table style="border-collapse: collapse; text-align: center; font-weight: bold;">
            <tr>
                <td colspan="2" style="border: 1px solid black; padding: 12px;">LHR</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 12px;">GOJ</td>
                <td style="border: 1px solid black; padding: 12px;">14</td>
            </tr>
        </table>
    </div>
    
    <!-- Footer -->
    <!--<div style="font-size: 10px; border-top:1px solid black; padding:4px 0; overflow:hidden; margin-top:8px;">-->
    <!--    <span style="float:left;">5-Aug-2025</span>-->
    <!--    <span style="float:right;">11:30 AM</span>-->
    <!--</div>-->



    </div>


<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>  
</html>

