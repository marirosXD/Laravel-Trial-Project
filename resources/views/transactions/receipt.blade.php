<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .receipt {
            max-width: 400px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 10px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .clinic-name {
            font-size: 20px;
            font-weight: bold;
        }
        .row {
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
        }
        .total {
            font-size: 18px;
            font-weight: bold;
            border-top: 2px solid #333;
            padding-top: 10px;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <div class="clinic-name">MEDICAL CLINIC CMS</div>
            <div>Payment Receipt</div>
            <div>Date: {{ $transaction->created_at->format('F d, Y') }}</div>
            <div>Receipt #: {{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</div>
        </div>
        
        <div class="row">
            <span>Patient Name:</span>
            <span><strong>{{ $transaction->appointment->patient->full_name }}</strong></span>
        </div>
        <div class="row">
            <span>Doctor:</span>
            <span>{{ $transaction->appointment->doctor->name }}</span>
        </div>
        <div class="row">
            <span>Appointment Date:</span>
            <span>{{ $transaction->appointment->appointment_date }}</span>
        </div>
        <div class="row">
            <span>Consultation Fee:</span>
            <span>${{ number_format($transaction->appointment->total_fee, 2) }}</span>
        </div>
        <div class="row">
            <span>Payment Method:</span>
            <span>{{ $transaction->payment_method }}</span>
        </div>
        <div class="row total">
            <span>Amount Paid:</span>
            <span>${{ number_format($transaction->amount_paid, 2) }}</span>
        </div>
        @php $balance = $transaction->appointment->total_fee - $transaction->amount_paid; @endphp
        @if($balance > 0)
        <div class="row">
            <span>Remaining Balance:</span>
            <span class="text-danger">${{ number_format($balance, 2) }}</span>
        </div>
        @endif
        
        <div class="footer">
            Thank you for choosing our clinic!<br>
            This is a system-generated receipt.
        </div>
    </div>
    
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
        <button onclick="window.close()" class="btn btn-secondary">Close</button>
    </div>
</body>
</html>