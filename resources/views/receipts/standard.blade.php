<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - {{ $donation->receipt_no }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.6;
        }
        .receipt-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
            background: #fff;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            max-width: 150px;
            max-height: 80px;
            margin-bottom: 10px;
        }
        .org-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .org-details {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }
        .receipt-title {
            font-size: 20px;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
        }
        .receipt-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 15px;
            background: #f9f9f9;
        }
        .info-section {
            flex: 1;
        }
        .info-label {
            font-weight: bold;
            color: #666;
            font-size: 10px;
            text-transform: uppercase;
        }
        .info-value {
            font-size: 14px;
            margin-top: 5px;
        }
        .donation-details {
            margin: 30px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: bold;
            color: #666;
        }
        .detail-value {
            text-align: right;
        }
        .amount-row {
            font-size: 18px;
            font-weight: bold;
            color: #059669;
            padding: 15px 0;
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            width: 45%;
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 60px;
            padding-top: 5px;
        }
        .qr-code {
            text-align: center;
            margin: 20px 0;
        }
        .qr-code img {
            max-width: 150px;
            max-height: 150px;
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            @if($donation->organization->logo_path)
                <img src="{{ public_path('storage/' . $donation->organization->logo_path) }}" alt="Logo" class="logo">
            @endif
            <div class="org-name">{{ $donation->organization->name }}</div>
            @if($donation->organization->pan_number)
                <div class="org-details">PAN: {{ $donation->organization->pan_number }}</div>
            @endif
            @if($donation->organization->reg_number_80g)
                <div class="org-details">80G Reg No: {{ $donation->organization->reg_number_80g }}</div>
            @endif
            @if($donation->organization->website)
                <div class="org-details">{{ $donation->organization->website }}</div>
            @endif
        </div>

        <div class="receipt-title">DONATION RECEIPT</div>

        <div class="receipt-info">
            <div class="info-section">
                <div class="info-label">Receipt Number</div>
                <div class="info-value">{{ $donation->receipt_no }}</div>
            </div>
            <div class="info-section">
                <div class="info-label">Date</div>
                <div class="info-value">{{ $donation->created_at->format('d M Y, h:i A') }}</div>
            </div>
        </div>

        <div class="donation-details">
            <div class="detail-row">
                <div class="detail-label">Donor Name:</div>
                <div class="detail-value">{{ $donation->donor_name }}</div>
            </div>
            @if($donation->donor_mobile)
            <div class="detail-row">
                <div class="detail-label">Mobile:</div>
                <div class="detail-value">{{ $donation->donor_mobile }}</div>
            </div>
            @endif
            @if($donation->donor_address)
            <div class="detail-row">
                <div class="detail-label">Address:</div>
                <div class="detail-value" style="text-align: right; max-width: 60%;">{{ $donation->donor_address }}</div>
            </div>
            @endif
            <div class="detail-row">
                <div class="detail-label">Payment Mode:</div>
                <div class="detail-value">{{ $donation->payment_mode }}</div>
            </div>
            @if($donation->payment_details && is_array($donation->payment_details))
                @foreach($donation->payment_details as $key => $value)
                    @if($value)
                    <div class="detail-row">
                        <div class="detail-label">{{ ucfirst(str_replace('_', ' ', $key)) }}:</div>
                        <div class="detail-value">{{ $value }}</div>
                    </div>
                    @endif
                @endforeach
            @endif
            <div class="detail-row amount-row">
                <div>Amount Received:</div>
                <div>₹{{ number_format($donation->amount, 2) }}</div>
            </div>
        </div>

        @if($donation->organization->qr_path)
        <div class="qr-code">
            <img src="{{ public_path('storage/' . $donation->organization->qr_path) }}" alt="QR Code">
        </div>
        @endif

        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">Donor Signature</div>
            </div>
            <div class="signature-box">
                <div class="signature-line">Authorized Signature</div>
            </div>
        </div>

        <div class="footer">
            @if($donation->organization->footer_text)
                <div>{{ $donation->organization->footer_text }}</div>
            @endif
            <div style="margin-top: 10px;">
                Collected by: {{ $donation->collector->name ?? 'N/A' }}
            </div>
            <div style="margin-top: 5px; font-size: 9px;">
                This is a computer-generated receipt. No signature required.
            </div>
        </div>
    </div>
</body>
</html>

