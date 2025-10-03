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
            <table class="table info-table mb-3">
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
        <table class="table table-bordered data-table mb-1" style="font-size:11px;">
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
            <tbody>
                <tr>
                    <td>GOJ</td>
                    <td class="center">5</td>
                    <td>IRAM</td>
                    <td>33303-1393347-8</td>
                    <td>923061592287</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">6</td>
                    <td>IRAM</td>
                    <td>33303-1393347-8</td>
                    <td>923061592287</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">7</td>
                    <td>ALM DAR</td>
                    <td></td>
                    <td>923000000000</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">8</td>
                    <td>ALM DAR</td>
                    <td> </td>
                    <td>923000000000</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">9</td>
                    <td>USMAN</td>
                    <td>33301 34221753</td>
                    <td>923333888872</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">10</td>
                    <td>SAJID</td>
                    <td>33105-0462167-9</td>
                    <td>923457880439</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">11</td>
                    <td>ZEEESHAN</td>
                    <td>33301-1106388-5</td>
                    <td>923260362943</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">12</td>
                    <td>ABRAR</td>
                    <td>33105-4845805-1</td>
                    <td>923065723841</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">15</td>
                    <td>LADY</td>
                    <td>33301-2089913-8</td>
                    <td>923006550212</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">16</td>
                    <td>LADY</td>
                    <td>33301-2089913-8</td>
                    <td>923006550212</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">19</td>
                    <td>RAZIA</td>
                    <td>33301-6620749-6</td>
                    <td>923</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">20</td>
                    <td>RAZIA</td>
                    <td>33301-6620749-6</td>
                    <td>923</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">21</td>
                    <td>SALEEM</td>
                    <td>35202-5789594-3</td>
                    <td>923060493528</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">22</td>
                    <td>SALEEM</td>
                    <td>35202-5789594-3</td>
                    <td>923060493528</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">23</td>
                    <td>ARSHAD</td>
                    <td>33301-9266909-7</td>
                    <td>923104834610</td>
                    <td>LHR</td>
                </tr>
                <tr>
                    <td>GOJ</td>
                    <td class="center">24</td>
                    <td>SHOAIB</td>
                    <td>33301-1232965-5</td>
                    <td>923229913911</td>
                    <td>LHR</td>
                </tr>
            </tbody>
        </table>
        </div>
        <div class="d-flex justify-content-end">
            <p class="fw-bold me-2 mb-0">Total Pax</p>
            <p class="fw-bold mb-0">16</p>
        </div>
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
