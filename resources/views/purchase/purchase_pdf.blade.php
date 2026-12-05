<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Purchase</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 10px;
            padding: 0;
            color: #333;
          
        }

        .purchase_pdf_container {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 5px;
        
        }

        .header-section {
            text-align: center;
            margin-bottom: 20px;
        }

        .header-section img {
            max-width: 120px;
            margin-bottom: 10px;
        }

        .purchase_pdf_head {
            color: #007bff;
            font-size: 24px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .purchase_pdf_table {
    width: 100%;
    table-layout: fixed;  /* Prevents content overflow */
    border-collapse: collapse;
}

.purchase_pdf_table th, .purchase_pdf_table td {
    word-wrap: break-word; /* Ensures text doesn't overflow */
    padding: 2px;
    font-size: 12px; /* Reduce font size for better fit */
}


        .purchase_pdf_table th {
            background-color: #007bff;
            color: #fff;
            font-size: 13px;
        }

        .purchase_pdf_table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .footer-section {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #555;
        }

        .footer-section p {
            margin: 5px 0;
        }
        .purchase_pdf_table td span {
  
    width: 60px;  /* Ensure uniform width */
    
}

         /* Payment Status Colors */
        .status-paid {
            background-color: #28a745;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
        }

        .status-partial {
            background-color: #007bff;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
        }

        .status-due {
            background-color: #fd7e14;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
        }

        .status-overdue {
            background-color: #dc3545;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
        }

    </style>
</head>
<body>

    <div class="purchase_pdf_container">
        <section class="header-section">
            <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('img/yamunaagro.png'))) }}" alt="Company Logo">
            <h1 class="purchase_pdf_head">Purchase</h1>
        </section>

        <table class="purchase_pdf_table">
            <thead>
                <tr>
                    <th>Order Date</th>
                    <th>@lang('purchase.ref_no')</th>
                    <th>Total Quantity</th>
                    <th>@lang('purchase.recieved_quantity13')</th>
                    <th>Due Quantity</th>
                    <th>Broker Name</th>
                    <th>@lang('purchase.supplier')</th>
                    <th>@lang('purchase.payment_status')</th>
                    <th>@lang('purchase.payment_due')</th>
                   
                </tr>
            </thead>
            <tbody>
                @foreach($purchases as $purchase)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($purchase->transaction_date)->format('Y-m-d') }}</td>
                    <td style="font-size:11px;">{{$purchase->ref_no}}</td>
                    <td>{{$purchase->total_quantity}}</td>
                    <td>{{$purchase->received_quantity}}</td>
                    <td>{{$purchase->due_quantity}}</td>
                    <td>{{!empty($purchase->brokername) ? $purchase->brokername : '--'}}</td>
                    <td>{{!empty($purchase->name) ? $purchase->name : $purchase->supplier_business_name}}</td>
                    <td>
                        @php
                            $status_class = '';
                            switch(strtolower($purchase->payment_status)) {
                                case 'paid': $status_class = 'status-paid'; break;
                                case 'partial': $status_class = 'status-partial'; break;
                                case 'due': $status_class = 'status-due'; break;
                                case 'overdue': $status_class = 'status-overdue'; break;
                            }
                        @endphp
                        <span class="{{ $status_class }}">{{ ucfirst($purchase->payment_status) }}</span>
                    </td>
                    <td>{!!$purchase->payment_due!!}</td>
                
                </tr>
                @endforeach
            </tbody>
        </table>

        <section class="footer-section">
            <p>Thank you for your business!</p>
            <p>&copy; 2024 Yamuna Agro</p>
        </section>
    </div>

</body>
</html>
