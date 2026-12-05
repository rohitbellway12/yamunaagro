<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Goods Receipt Note (GRN)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 0;
            color: #333;
        }
        .header-section {
            text-align: center;
            margin-bottom: 20px;
        }
        .header-section img {
            max-width: 100px;
        }
        .company-details{
            display: flex;
            justify-content: space-between;
        }
        .company-details, .grn-details {
            margin-bottom: 20px;
        }
        .company-details h2, .grn-details h3 {
            margin: 0;
        }
        .grn-table {
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            border-collapse: collapse;
            margin-bottom: 20px;
            box-sizing: border-box;
        }
        .grn-table th, .grn-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            word-break: break-word;
        }
        .grn-table th {
            background-color: #f4f4f4;
        }
        .footer-section {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <section class="header-section">
       <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('img/yamunaagro.png'))) }}" alt="Company Logo">
        <h1>Goods Receipt Note (GRN)</h1>
    </section>

    <section class="company-details">
        <div>
            <p>Ref No : {{$grn->ref_no}}</p>
        </div>
        <div>
            
         {{--   <p>Date :  {{ \Carbon\Carbon::parse($grn->custom_grn_date)->format('d-m-Y h:i A') }}</p> --}}
         
          @if ($grn->draft_date)
                <p>Draft Date(In Time) :  {{ \Carbon\Carbon::parse($grn->draft_date)->format('d-m-Y h:i A') }}</p>

                <p>Grn Date(Out Time) :  {{ \Carbon\Carbon::parse($grn->custom_grn_date)->format('d-m-Y h:i A') }}</p>
                @else
                <p>Date :  {{ \Carbon\Carbon::parse($grn->custom_grn_date)->format('d-m-Y h:i A') }}</p>
            @endif
        </div>
         
    </section>
    <section>
        <h4>M/s : {{empty($purchase->contact->first_name) ? $purchase->contact->supplier_business_name : $purchase->contact->first_name }}</h4>
        <h4>Place : {{$purchase->contact->city}}</h4>
    </section>

    <section>
        <div>
            <p>Dear Sir,</p>
        </div>
        <div>
            <p>Today We Received {{$grn->received_quantity}} {{$purchase->purchase_lines[0]->product->unit->short_name}} of {{$purchase->purchase_lines[0]->product->name}} From You,with invoice number {{$grn->invoice_number}}</p>
            @if(!empty($purchase->bag_type) && $purchase->bag_type != 'none' && !empty($grn->bags))
                <p>Through Your Vehicle No. {{$grn->vehicle_number}} in {{$grn->bags}} Bags.</p><br>
            @else
                <p>Through Your Vehicle No. {{$grn->vehicle_number}}.</p><br>
            @endif
            @if($grn->purchase->delivery_term == 'for')
           <p>Freight is been paid by you so we have not paid any freight.</p><br>
            @endif
        </div>
    </section>



    <table class="grn-table">
        <thead>
            <tr>
              
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Gross Weight</td>
                <td>{{$grn->gross_weight}}</td>
            </tr>
            <tr>
                <td>Tare Weight</td>
                <td>{{$grn->tare_weight}}</td>
            </tr>
            <tr>
                <td>Net Weight</td>
                <td>{{$grn->net_weight}}</td>
            </tr>
            <tr>
                <td>Net Weight(Without Bags Kgs)</td>
                <td>{{$grn->net_weight_without_kgs_bag}}</td>
            </tr>
        </tbody>
    </table>

    <section class="footer-section">
        <p>Thank you for your business!</p>
        <p>&copy; 2024 Yamuna Agro</p>
    </section>

</body>
</html>
