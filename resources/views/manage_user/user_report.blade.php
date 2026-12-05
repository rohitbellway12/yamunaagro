<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <style>
        /* Base styling */

        .pdf_report_container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header styling */
        .pdf_report_header {
            width: 100%;
            height: 250px; /* Increased height for better coverage */
               padding: 0;
            margin: 0;
            
        }
        .pdf_report_header img {
           
            width: 100%;
            height: 100%;
            object-fit: cover; /* Changed to fill to cover the entire header area */
        }


        /* Profile information styling */
        .pdf_report_profile-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .pdf_report_profile-header h1 {
            font-size: 26px;
            text-transform: capitalize;
            margin: 0;
            font-weight: bold;
            color: #2a2a2a;
        }
        .pdf_report_profile-header p {
            font-size: 16px;
            color: #666;
            margin-top: 5px;
        }

        /* Profile details styling */
        .pdf_report_profile-details {
            margin-top: 40px;
        }
        .pdf_report_profile-details h3 {
            font-size: 20px;
            margin-bottom: 15px;
            color: #444;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .pdf_report_profile-details p {
            margin: 8px 0;
            font-size: 16px;
        }
        .pdf_report_profile-details span {
            font-weight: bold;
            color: #444;
        }

        /* Footer (optional) */
        .pdf_report_footer {
            text-align: center;
            font-size: 12px;
            color: #aaa;
            margin-top: 50px;
        }
    </style>
</head>
<body class="pdf_report_body">
    <!-- Header with Image -->
    <header class="pdf_report_header">
        <img src="{{ public_path('img/pdfheader.png') }}" alt="Company Header Image">
    </header>

    <div class="pdf_report_container">
        <!-- Profile Header Section -->
        <div class="pdf_report_profile-header">
            <h1 >{{ $user->first_name }} {{ $user->last_name }}</h1>
            <p>{{ $user->email }}</p>
        </div>

        <!-- User Details Section -->
        <div class="pdf_report_profile-details">
            <h3>User Information</h3>
            <p><span>Name:</span> {{ $user->first_name }} {{ $user->last_name }}</p>
            <p><span>Email:</span> {{ $user->email }}</p>
            <p><span>Phone:</span> {{ $user->phone }}</p>
            <p><span>Address:</span> {{ $user->address }}</p>
            <p><span>Joined:</span> {{\Carbon\Carbon::parse($user->joining_date)->format('Y-m-d')  }}</p>
        </div>
        <div class="pdf_report_profile-details">
            <h3>Bank Details</h3>
            <p><span>Account Number:</span> {{ $user->account_number }}</p>
            <p><span>Account Holder Name:</span> {{ $user->account_holder_name }}</p>
            <p><span>IFSC Code:</span> {{ $user->ifsc_code }}</p>
            <p><span>Bank Name:</span> {{ $user->bank_name }}</p>
            <p><span>Branch:</span> {{ $user->branch }}</p>

        </div>
    </div>

    <!-- Footer (optional) -->
    <footer class="pdf_report_footer">
        <p>Generated on {{ \Carbon\Carbon::now()->toFormattedDateString() }}</p>
    </footer>
</body>
</html>
