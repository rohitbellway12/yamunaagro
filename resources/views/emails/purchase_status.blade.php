<!DOCTYPE html>
<html>
<head>
    <title>Purchase Update</title>
</head>
<body>
    <p>Dear Sir,</p>

    {{-- <p>We would like to inform you regarding the recent purchase update. Please find the details below:</p> --}}
    <div>{!! $email_body !!}</div>
    <p><strong>Invoice Number:</strong> {{ $invoice_number }}</p>
    <p><strong>Rebate Amount:</strong> {{ $rebate_amount }}</p>
    <p><strong>Date:</strong> {{ $date }}</p>
    <p><strong>Vehicle Number:</strong> {{ $vehicle_number }}</p>

    <h4>Quality Parameters:</h4>
    {{-- <table border="1" cellpadding="5" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="text-align: left;">Quality Parameter</th>
                <th style="text-align: left;">Quality Description</th>
            </tr>
        </thead>
        <tbody>
            <!-- Dynamically Loop through parameters and descriptions -->
            @foreach($parameters as $key => $param)
                <tr>
                    <td><strong>{{ $param }}</strong></td>
                    <td>{{ $descriptions[$key] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table> --}}

<table border="1" cellpadding="5" cellspacing="0" style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th style="text-align: left;">Quality Parameter</th>
            <th style="text-align: left;">Quality Description</th>
        </tr>
    </thead>
    <tbody>
        @if(count($parameters) > 0)
            @foreach($parameters as $key => $param)
                <tr>
                    <td><strong>{{ $param }}</strong></td>
                    <td>{{ $descriptions[$key] ?? 'No description provided' }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="2">No parameters available.</td>
            </tr>
        @endif
    </tbody>
</table>

    

    <p>Sent by: {{ $sender_email }}</p>
</body>
</html>
