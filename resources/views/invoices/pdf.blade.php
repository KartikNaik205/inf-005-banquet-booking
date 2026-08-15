<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>
        Invoice {{ $invoice->invoice_code }}
    </title>

    <style>

        /* =========================================================
           A4 PAGE
        ========================================================= */

        @page {
            size: A4 portrait;
            margin: 35px 55px 35px 55px;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10px;
            color: #1f2937;
        }

        body {
            width: 100%;
        }

        /*
         * The @page margins control the printable area.
         * The invoice container is slightly narrower than
         * the available printable area so the document has
         * balanced whitespace on both sides.
         */

        .page {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .invoice-container {
            width: 94%;
            margin: 0 auto;
            padding: 0;
        }


        /* =========================================================
           HEADER
        ========================================================= */

        .header {
            width: 100%;
            margin: 0 0 20px 0;
            padding: 0 0 15px 0;
            border-bottom: 2px solid #0f172a;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .header-left {
            width: 62%;
            vertical-align: top;
            text-align: left;
            padding: 0;
        }

        .header-right {
            width: 38%;
            vertical-align: top;
            text-align: right;
            padding: 0;
        }

        .business-name {
            margin: 0;
            padding: 0;
            font-size: 27px;
            line-height: 1.15;
            font-weight: bold;
            color: #0f172a;
        }

        .business-subtitle {
            margin-top: 5px;
            font-size: 9px;
            color: #64748b;
        }

        .business-contact {
            margin-top: 9px;
            font-size: 8px;
            line-height: 1.7;
            color: #475569;
        }

        .invoice-title {
            margin: 0;
            padding: 0;
            font-size: 25px;
            line-height: 1.15;
            font-weight: bold;
            color: #0f172a;
        }

        .invoice-number {
            margin-top: 7px;
            font-size: 9px;
            color: #475569;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            margin-top: 9px;
            padding: 5px 10px;
            background: #e2e8f0;
            color: #334155;
            font-size: 8px;
            font-weight: bold;
        }


        /* =========================================================
           CUSTOMER / BOOKING
        ========================================================= */

        .info-section {
            width: 100%;
            margin-bottom: 20px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .info-column {
            width: 50%;
            vertical-align: top;
            padding: 0;
        }

        .info-column:first-child {
            padding-right: 5px;
        }

        .info-column:last-child {
            padding-left: 5px;
        }

        .info-box {
            width: 100%;
            height: 94px;
            padding: 12px 13px;
            border: 1px solid #dbe2ea;
            background: #f8fafc;
        }

        .section-title {
            margin: 0 0 10px 0;
            padding-bottom: 7px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 0.4px;
            color: #0f172a;
        }

        .info-row {
            width: 100%;
            margin-bottom: 7px;
            font-size: 8px;
            line-height: 1.5;
        }

        .label {
            color: #64748b;
        }

        .value {
            color: #111827;
            font-weight: bold;
        }


        /* =========================================================
           SERVICE DETAILS
        ========================================================= */

        .details {
            width: 100%;
            margin-bottom: 20px;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .details-table th {
            padding: 8px 9px;
            background: #0f172a;
            color: #ffffff;
            text-align: left;
            font-size: 8px;
            font-weight: bold;
        }

        .details-table td {
            padding: 9px;
            border: 1px solid #e2e8f0;
            font-size: 8px;
            color: #374151;
        }


        /* =========================================================
           AMOUNT SUMMARY
        ========================================================= */

        .amount-section {
            width: 100%;
            margin-bottom: 20px;
        }

        .amount-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .amount-table th {
            padding: 8px 9px;
            background: #0f172a;
            color: #ffffff;
            text-align: left;
            font-size: 8px;
            font-weight: bold;
        }

        .amount-table th:last-child {
            text-align: right;
        }

        .amount-table td {
            padding: 7px 9px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 8px;
        }

        .amount-table td:last-child {
            text-align: right;
            font-weight: bold;
            white-space: nowrap;
        }

        .total-row td {
            padding-top: 10px;
            padding-bottom: 10px;
            border-top: 2px solid #0f172a;
            border-bottom: none;
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
        }

        .paid-row td {
            padding-top: 8px;
            padding-bottom: 8px;
            color: #15803d;
        }

        .balance-row td {
            padding-top: 10px;
            padding-bottom: 10px;
            background: #fef2f2;
            border-bottom: none;
            color: #b91c1c;
            font-size: 9px;
            font-weight: bold;
        }


        /* =========================================================
           NOTES
        ========================================================= */

        .notes {
            width: 100%;
            margin-bottom: 18px;
            padding: 10px 12px;
            border: 1px solid #dbe2ea;
            background: #f8fafc;
        }

        .notes-title {
            margin-bottom: 5px;
            font-size: 9px;
            font-weight: bold;
            color: #0f172a;
        }

        .notes-text {
            font-size: 8px;
            line-height: 1.5;
            color: #475569;
        }


        /* =========================================================
           PAYMENT INFORMATION
        ========================================================= */

        .payment-note {
            width: 100%;
            margin-bottom: 18px;
            padding: 10px 12px;
            background: #f8fafc;
            border-left: 3px solid #0f172a;
        }

        .payment-note-title {
            margin-bottom: 4px;
            font-size: 8px;
            font-weight: bold;
            color: #0f172a;
        }

        .payment-note-text {
            font-size: 7px;
            line-height: 1.5;
            color: #64748b;
        }


        /* =========================================================
           FOOTER
        ========================================================= */

        .footer {
            width: 100%;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #cbd5e1;
            text-align: center;
            font-size: 7px;
            line-height: 1.5;
            color: #64748b;
        }

        .footer strong {
            color: #334155;
        }


        /* =========================================================
           DOMPDF PAGE BREAK PROTECTION
        ========================================================= */

        .invoice-container,
        .header,
        .info-section,
        .details,
        .amount-section,
        .notes,
        .payment-note,
        .footer {
            page-break-inside: avoid;
        }

    </style>

</head>


<body>

<div class="page">

    <div class="invoice-container">


        {{-- =====================================================
             HEADER
        ===================================================== --}}

        <div class="header">

            <table class="header-table">

                <tr>

                    <td class="header-left">

                        <div class="business-name">
                            Samaroh
                        </div>

                        <div class="business-subtitle">
                            Banquet &amp; Event Management
                        </div>

                        <div class="business-contact">

                            Email: info@samaroh.com
                            <br>

                            Mobile: +91 XXXXX XXXXX

                        </div>

                    </td>


                    <td class="header-right">

                        <div class="invoice-title">
                            INVOICE
                        </div>

                        <div class="invoice-number">

                            Invoice No:
                            <strong>
                                {{ $invoice->invoice_code }}
                            </strong>

                        </div>

                        <div class="status">

                            {{ ucwords(str_replace('_', ' ', $invoice->status)) }}

                        </div>

                    </td>

                </tr>

            </table>

        </div>


        {{-- =====================================================
             CUSTOMER / BOOKING INFORMATION
        ===================================================== --}}

        <div class="info-section">

            <table class="info-table">

                <tr>

                    <td class="info-column">

                        <div class="info-box">

                            <div class="section-title">
                                BILL TO
                            </div>

                            <div class="info-row">

                                <span class="label">
                                    Customer:
                                </span>

                                <span class="value">
                                    {{ $invoice->customer?->name ?? 'N/A' }}
                                </span>

                            </div>

                            <div class="info-row">

                                <span class="label">
                                    Customer ID:
                                </span>

                                <span class="value">
                                    #{{ $invoice->customer_id }}
                                </span>

                            </div>

                        </div>

                    </td>


                    <td class="info-column">

                        <div class="info-box">

                            <div class="section-title">
                                BOOKING INFORMATION
                            </div>

                            <div class="info-row">

                                <span class="label">
                                    Booking:
                                </span>

                                <span class="value">
                                    #{{ $invoice->booking_id }}
                                </span>

                            </div>

                            <div class="info-row">

                                <span class="label">
                                    Invoice Date:
                                </span>

                                <span class="value">
                                    {{ $invoice->invoice_date?->format('d M Y') ?? 'N/A' }}
                                </span>

                            </div>

                            <div class="info-row">

                                <span class="label">
                                    Due Date:
                                </span>

                                <span class="value">
                                    {{ $invoice->due_date?->format('d M Y') ?? 'N/A' }}
                                </span>

                            </div>

                        </div>

                    </td>

                </tr>

            </table>

        </div>


        {{-- =====================================================
             SERVICE INFORMATION
        ===================================================== --}}

        <div class="details">

            <table class="details-table">

                <tr>

                    <th style="width: 55%;">
                        Description
                    </th>

                    <th style="width: 20%;">
                        Booking
                    </th>

                    <th style="width: 25%;">
                        Invoice Date
                    </th>

                </tr>

                <tr>

                    <td>
                        Banquet / Event Services
                    </td>

                    <td>
                        #{{ $invoice->booking_id }}
                    </td>

                    <td>
                        {{ $invoice->invoice_date?->format('d M Y') ?? 'N/A' }}
                    </td>

                </tr>

            </table>

        </div>


        {{-- =====================================================
             FINANCIAL SUMMARY
        ===================================================== --}}

        <div class="amount-section">

            <table class="amount-table">

                <tr>

                    <th style="width: 70%;">
                        Description
                    </th>

                    <th style="width: 30%;">
                        Amount
                    </th>

                </tr>


                <tr>

                    <td>
                        Subtotal
                    </td>

                    <td>
                        ₹{{ number_format($invoice->subtotal, 2) }}
                    </td>

                </tr>


                <tr>

                    <td>
                        Tax
                    </td>

                    <td>
                        ₹{{ number_format($invoice->tax_amount, 2) }}
                    </td>

                </tr>


                <tr>

                    <td>
                        Discount
                    </td>

                    <td>
                        − ₹{{ number_format($invoice->discount_amount, 2) }}
                    </td>

                </tr>


                <tr class="total-row">

                    <td>
                        TOTAL AMOUNT
                    </td>

                    <td>
                        ₹{{ number_format($invoice->total_amount, 2) }}
                    </td>

                </tr>


                <tr class="paid-row">

                    <td>
                        Amount Paid
                    </td>

                    <td>
                        ₹{{ number_format($invoice->amount_paid, 2) }}
                    </td>

                </tr>


                <tr class="balance-row">

                    <td>
                        BALANCE DUE
                    </td>

                    <td>
                        ₹{{ number_format($invoice->balance_due, 2) }}
                    </td>

                </tr>

            </table>

        </div>


        {{-- =====================================================
             NOTES
        ===================================================== --}}

        @if ($invoice->notes)

            <div class="notes">

                <div class="notes-title">
                    Notes
                </div>

                <div class="notes-text">
                    {{ $invoice->notes }}
                </div>

            </div>

        @endif


        {{-- =====================================================
             PAYMENT INFORMATION
        ===================================================== --}}

        <div class="payment-note">

            <div class="payment-note-title">
                Payment Information
            </div>

            <div class="payment-note-text">

                Please retain this invoice for your records.
                Payments made against this invoice are recorded
                through Samaroh's payment management system.

            </div>

        </div>


        {{-- =====================================================
             FOOTER
        ===================================================== --}}

        <div class="footer">

            <strong>Samaroh</strong>
            &nbsp; | &nbsp;
            Banquet &amp; Event Management

            <br>

            Thank you for choosing Samaroh.

        </div>


    </div>

</div>

</body>

</html>