<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>
        Payment {{ $payment->payment_code }}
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

        .page {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .payment-container {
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

        .payment-title {
            margin: 0;
            padding: 0;
            font-size: 23px;
            line-height: 1.15;
            font-weight: bold;
            color: #0f172a;
        }

        .payment-number {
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
           CUSTOMER / PAYMENT INFORMATION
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

        /*
         * Both information boxes intentionally use the
         * same fixed height so they remain perfectly aligned.
         */

        .info-box {
            width: 100%;
            height: 112px;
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
           TRANSACTION INFORMATION
        ========================================================= */

        .transaction-section {
            width: 100%;
            margin-bottom: 20px;
        }

        .transaction-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .transaction-table th {
            padding: 8px 9px;
            background: #0f172a;
            color: #ffffff;
            text-align: left;
            font-size: 8px;
            font-weight: bold;
        }

        .transaction-table td {
            padding: 9px;
            border: 1px solid #e2e8f0;
            font-size: 8px;
            color: #374151;
        }


        /* =========================================================
           PAYMENT AMOUNT
        ========================================================= */

        .amount-section {
            width: 100%;
            margin-bottom: 20px;
        }

        .amount-box {
            width: 100%;
            border: 1px solid #dbe2ea;
            background: #f8fafc;
            padding: 14px 16px;
        }

        .amount-table {
            width: 100%;
            border-collapse: collapse;
        }

        .amount-label {
            font-size: 9px;
            color: #64748b;
        }

        .amount-value {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
        }


        /* =========================================================
           INVOICE SUMMARY
        ========================================================= */

        .summary-section {
            width: 100%;
            margin-bottom: 20px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .summary-table th {
            padding: 8px 9px;
            background: #0f172a;
            color: #ffffff;
            text-align: left;
            font-size: 8px;
            font-weight: bold;
        }

        .summary-table th:last-child {
            text-align: right;
        }

        .summary-table td {
            padding: 8px 9px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 8px;
        }

        .summary-table td:last-child {
            text-align: right;
            font-weight: bold;
            white-space: nowrap;
        }

        .balance-row td {
            padding-top: 10px;
            padding-bottom: 10px;
            background: #f8fafc;
            border-bottom: none;
            color: #0f172a;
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

        .payment-container,
        .header,
        .info-section,
        .transaction-section,
        .amount-section,
        .summary-section,
        .notes,
        .payment-note,
        .footer {
            page-break-inside: avoid;
        }

    </style>

</head>


<body>

<div class="page">

    <div class="payment-container">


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

                        <div class="payment-title">
                            PAYMENT RECEIPT
                        </div>

                        <div class="payment-number">

                            Payment No:
                            <strong>
                                {{ $payment->payment_code }}
                            </strong>

                        </div>

                        <div class="status">

                            {{ ucfirst($payment->status) }}

                        </div>

                    </td>

                </tr>

            </table>

        </div>


        {{-- =====================================================
             CUSTOMER / PAYMENT INFORMATION
        ===================================================== --}}

        <div class="info-section">

            <table class="info-table">

                <tr>

                    <td class="info-column">

                        <div class="info-box">

                            <div class="section-title">
                                CUSTOMER
                            </div>

                            <div class="info-row">

                                <span class="label">
                                    Customer:
                                </span>

                                <span class="value">
                                    {{ $payment->customer?->name ?? 'N/A' }}
                                </span>

                            </div>

                            <div class="info-row">

                                <span class="label">
                                    Customer ID:
                                </span>

                                <span class="value">
                                    #{{ $payment->customer_id }}
                                </span>

                            </div>

                        </div>

                    </td>


                    <td class="info-column">

                        <div class="info-box">

                            <div class="section-title">
                                PAYMENT INFORMATION
                            </div>

                            <div class="info-row">

                                <span class="label">
                                    Payment Date:
                                </span>

                                <span class="value">
                                    {{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}
                                </span>

                            </div>

                            <div class="info-row">

                                <span class="label">
                                    Payment Type:
                                </span>

                                <span class="value">
                                    {{ ucfirst($payment->payment_type) }}
                                </span>

                            </div>

                            <div class="info-row">

                                <span class="label">
                                    Payment Method:
                                </span>

                                <span class="value">
                                    {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                                </span>

                            </div>

                        </div>

                    </td>

                </tr>

            </table>

        </div>


        {{-- =====================================================
             TRANSACTION INFORMATION
        ===================================================== --}}

        <div class="transaction-section">

            <table class="transaction-table">

                <tr>

                    <th style="width: 34%;">
                        Invoice
                    </th>

                    <th style="width: 33%;">
                        Booking
                    </th>

                    <th style="width: 33%;">
                        Transaction Reference
                    </th>

                </tr>

                <tr>

                    <td>
                        {{ $payment->invoice?->invoice_code ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $payment->booking?->booking_code
                            ?? ('Booking #' . $payment->booking_id) }}
                    </td>

                    <td>
                        {{ $payment->transaction_reference ?: 'N/A' }}
                    </td>

                </tr>

            </table>

        </div>


        {{-- =====================================================
             PAYMENT AMOUNT
        ===================================================== --}}

        <div class="amount-section">

            <div class="amount-box">

                <table class="amount-table">

                    <tr>

                        <td class="amount-label">
                            PAYMENT AMOUNT
                        </td>

                        <td class="amount-value">
                            ₹{{ number_format($payment->amount, 2) }}
                        </td>

                    </tr>

                </table>

            </div>

        </div>


        {{-- =====================================================
             INVOICE SUMMARY
        ===================================================== --}}

        @if ($payment->invoice)

            <div class="summary-section">

                <table class="summary-table">

                    <tr>

                        <th style="width: 70%;">
                            Invoice Summary
                        </th>

                        <th style="width: 30%;">
                            Amount
                        </th>

                    </tr>

                    <tr>

                        <td>
                            Invoice Total
                        </td>

                        <td>
                            ₹{{ number_format($payment->invoice->total_amount, 2) }}
                        </td>

                    </tr>

                    <tr>

                        <td>
                            Amount Paid
                        </td>

                        <td>
                            ₹{{ number_format($payment->invoice->amount_paid, 2) }}
                        </td>

                    </tr>

                    <tr class="balance-row">

                        <td>
                            BALANCE DUE
                        </td>

                        <td>
                            ₹{{ number_format($payment->invoice->balance_due, 2) }}
                        </td>

                    </tr>

                </table>

            </div>

        @endif


        {{-- =====================================================
             NOTES
        ===================================================== --}}

        @if ($payment->notes)

            <div class="notes">

                <div class="notes-title">
                    Notes
                </div>

                <div class="notes-text">
                    {{ $payment->notes }}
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

                This document confirms that the payment shown above
                has been recorded through Samaroh's payment management
                system. Please retain this receipt for your records.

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