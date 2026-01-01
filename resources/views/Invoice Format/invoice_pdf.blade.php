<!DOCTYPE html>
<html>

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="{{ asset('public/images/logo-black.png') }}" type="image/png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <title>Tax Invoice</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
        }

        .invoice-header,
        .invoice-footer {
            text-align: end;
            margin-bottom: 20px;
        }

        .invoice-header h2 {
            margin: 0;
            text-align: center;
        }

        .qr-code {
            text-align: right;
        }

        .details-table,
        .items-table,
        .summary-table,
        .amount-table {
            width: 100%;
            margin-top: 20px;
        }

        .details-table td,
        .details-table th,
        .items-table td,
        .items-table th,
        .summary-table td,
        .summary-table th,
        .amount-table td,
        .amount-table th {
            border: 1px solid #000000;
            text-align: left;
        }

        .items-table th,
        .summary-table th {
            text-align: center;
        }

        .items-table th,
        .items-table td {
            text-align: center;
        }

        .summary-table td,
        .summary-table th {
            text-align: center;
        }

        .total-row {
            font-weight: bold;
        }

        .amount-in-words,
        .tax-amount-in-words {
            margin-top: 5px;
        }

        .folr {
            font-size: 12px;
            font-weight: 600;
        }

        .folr-1 {
            font-size: 15px;
            font-weight: 600;
        }

        h4.folr span {
            font-size: 12px;
            font-weight: 500;
            margin-left: 7px;
        }

        .declaration,
        .footer {
            margin-top: 4px;
            font-size: 12px;
        }

        td.non {
            border: rgb(0, 0, 0);
        }

        .bod {
            border: 1px solid;
            height: 90%;
        }

        .details-table,
        .items-table,
        .summary-table,
        .amount-table {
            width: 100%;
            margin-top: 0px;
        }

        td.romov {
            height: 153px;
            border-bottom: none;
            border-top: none;
            text-align: end;
        }

        td.romov1 {
            border-bottom: none;
        }

        td.romov2 {
            border-bottom: none;
            border-top: none;
        }

        td.romov1 {
            border-bottom: none;
            border-top: none;
        }

        td.romov5 {
            border: none;
            text-align: right;
            padding-right: 5px;
        }

        /* Hide elements completely */
        .hidden-element {
            display: none !important;
        }

        @media only screen and (max-width: 600px) {
            td strong {
                font-size: 8px !important;
            }

            h4.folr {
                font-size: 11px;
                font-weight: 600;
            }

            h4.folr span {
                font-size: 9px;
                font-weight: 500;
                margin-left: 7px;
            }

            p.endt {
                font-size: 8px !important;
                font-weight: 600;
                margin: 5px 0px;
            }

            th {
                text-align: inherit;
                font-size: 8px;
            }

            td span {
                font-size: 8px !important;
            }

            .items-table th,
            .items-table td {
                text-align: center;
                font-size: 8px;
            }

            .invoice-header h2 {
                margin: 0;
                text-align: center;
                font-size: 20px;
            }

            .invoice-footer1 h5 {
                font-size: 10px !important;
            }

            .invoice-footer1 h6 {
                font-size: 8px !important;
            }

            .declaration p {
                margin: 7px 0px;
                font-size: 8px;
            }

            p.endt1 {
                margin: 2px;
                font-size: 8px !important;
            }

            .invoice-header h4 {
                font-size: 10px;
            }

            .details-table td,
            .details-table th,
            .items-table td,
            .items-table th,
            .summary-table td,
            .summary-table th,
            .amount-table td,
            .amount-table th {
                text-align: left;
                font-size: 8px;
            }

            td.rom {
                height: 61px !important;
                border: none;
                align-items: normal;
                float: left;
                width: 200%;
            }

            td.romov5 {
                border: none;
                text-align: right;
                padding-right: 5px;
            }
        }

        td.romo {
            border-bottom: none;
        }

        td.rol {
            border-top: none;
        }

        td span {
            font-size: 12px;
        }

        td strong {
            font-size: 12px;
        }

        td.dome {
            display: flex;
            flex-direction: column;
            border: none;
        }

        td.dome1 {
            display: flex;
            flex-direction: column;
        }

        tr.dot th {
            background: #dad5d59e;
            font-weight: 700;
        }

        td.rom {
            height: 106px !important;
            border: none;
            align-items: normal;
            float: left;
            width: 200%;
        }

        p.endt {
            font-size: 12px;
            font-weight: 600;
            margin: 3px 0px;
        }

        p.endt1 {
            margin: 2px;
            font-size: 12px;
        }

        .invoice-footer1 {
            text-align: center;
            margin-top: 5px;
        }

        .invoice-footer1 h5 {
            font-size: 12px;
        }

        .invoice-footer1 h6 {
            font-size: 12px;
        }

        .Diameter-2-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .Diameter-2 {
            flex-grow: 1;
        }

        td.buyer-info {
            width: 50%;
        }

        .container {
            padding: 0px 20px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #090909;
            padding: 0px;
            text-align: center;
        }

        .items-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .dot {
            background-color: #eaeaea;
        }

        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="invoice-header">
            @if ($duplicate)
                <h2>Duplicate Invoice</h2>
            @elseif($isWithoutTax)
                <h2></h2>
            @else
                <h2>Tax Invoice</h2>
            @endif
        </div>

        <div class="bod">
            <table class="details-table">
                <tbody>
                    <tr>
                        <td rowspan="3" class="contact-info">
                            @if ($isWithoutTax)
                                <!-- For WITHOUT TAX invoice: show only company name -->
                                <div class="company-name">
                                    <strong>Z.S</strong>
                                </div>
                            @else
                                <!-- For normal invoice: show full details -->
                                <div class="company-name"><b style="font-size: 16px">Zedess Dyeing</b></div>
                                <div class="address">
                                    Plot No.73/7,Canal Road, Nr.Gulabnagar, Sewage Farm-Gayaspur Road
                                    Beherampura, Pincode 380022
                                </div>
                                <div class="location">
                                    <span class="label"></span> Ahmedabad
                                    <span class="label"></span> Gujarat
                                </div>
                                <div class="gst">
                                    <span class="label"></span>24AKEPB2310C1ZA
                                </div>
                            @endif
                        </td>

                        @foreach ($invoice_data as $invoice)
                            <td colspan="1">
                                <strong class="rp">Invoice No.</strong><br>

                                @if (!$isWithoutTax)
                                    {{ $invoice->gst_invoice_no ?? 'N/A' }}
                                @else
                                    {{ $invoice->invoice_no ?? 'N/A' }}
                                @endif
                            </td>

                            @if (!$isWithoutTax)
                                <td><strong class="rp">DC No.</strong><br> {{ $invoice->dc_number }}</td>
                            @else
                                <!-- Add empty cells to maintain table structure when fields are hidden -->
                                <td colspan="2" class="hidden-element"></td>
                            @endif
                            <td colspan="{{ $isWithoutTax ? '4' : '3' }}"><strong class="rp">Date</strong><br>
                                {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td colspan="2"><strong class="rp">Quality</strong><br> {{ $invoice->quality }}</td>
                        <td colspan="3"><strong class="rp">Marking</strong><br> {{ $invoice->marking }}</td>
                    </tr>
                    <tr>
                        @if (!empty($invoice->comp_cal_cm) && ($invoice->comp || $invoice->cal))
                            <td colspan="4"><strong class="rp">Knitting</strong><br> {{ $invoice->knitting }}
                            </td>
                            <td>
                                <strong class="rp">
                                    @if ($invoice->comp)
                                        Compact
                                    @elseif($invoice->cal)
                                        Calendar
                                    @endif
                                </strong><br>
                                <span>Value: {{ $invoice->comp_cal_cm }}</span>
                            </td>
                        @else
                            <td colspan="5"><strong class="rp">Knitting</strong><br> {{ $invoice->knitting }}
                            </td>
                        @endif
                    </tr>
                    @endforeach
                    <tr>
                        <td rowspan="2" class="buyer-info">
                            <div class="buyer-title"><strong>Buyer (Bill to)</strong></div>
                            @if ($isWithoutTax)
                                <div class="buyer-detail">
                                    <strong>{{ $invoice->client->client_firmName }}</strong>
                                </div>
                            @else
                                <div class="buyer-detail">
                                    <strong>{{ $invoice->client->client_firmName }}</strong>
                                </div>
                                <div class="buyer-detail">
                                    <span class="label"></span> {{ $invoice->client->client_address }}
                                </div>
                                <div class="buyer-detail">
                                    <span class="label"></span> {{ $invoice->client->client_city }}
                                    <span class="label"></span> {{ $invoice->client->client_state }}
                                </div>
                                <div class="buyer-detail">
                                    <span class="label"></span>{{ $invoice->client->client_phoneNumber }}
                                </div>
                                <div class="buyer-detail">
                                    <span class="label"></span>{{ $invoice->client->client_gstNo }}
                                </div>
                            @endif
                        </td>
                        {{-- ===================== DIAMETER 1 ===================== --}}
<td colspan="5" class="Diameter-1">
    <div class="Diameter-2-container">
        <div class="Diameter-2">
            <strong class="rp" style="width:100%;">
                Diameter ({{ $invoice->diameter_name1 }})
            </strong>
        </div>

        <table style="width:100%; font-size: 8px">
            {{-- Diameter Values --}}
            <tr>
                @php
                    $diameters1 = $invoice->daimeter1 ?? '';
                    $diameterList1 = array_filter(array_map('trim', explode(',', $diameters1)));
                @endphp

                @foreach ($diameterList1 as $value1)
                    <td>{{ $value1 }}</td>
                @endforeach
            </tr>

            {{-- Quantity Values --}}
            <tr>
                @php
                    $quantities1 = $invoice->quantity1 ?? '';
                    $quantityList1 = array_filter(array_map('trim', explode(',', $quantities1)));
                    $total1 = 0;
                @endphp

                @foreach ($quantityList1 as $value2)
                    <td>{{ $value2 }}</td>
                    @php $total1 += (float) $value2; @endphp
                @endforeach

                <td style="font-weight:500">{{ $total1 }}</td>
            </tr>
        </table>
    </div>
</td>
</tr>

{{-- ===================== DIAMETER 2 / NOTES ===================== --}}
<tr>
@if (!empty($invoice->daimeter2) && !empty($invoice->quantity2))
    <td colspan="5" class="Diameter-1">
        <div class="Diameter-2-container">
            <div class="Diameter-2">
                <strong class="rp" style="width:100%;">
                    Diameter ({{ $invoice->diameter_name2 }})
                </strong>
            </div>

            <table style="width:100%; font-size: 8px;">
                {{-- Diameter 2 Values --}}
                <tr>
                    @php
                        $diameters2 = $invoice->daimeter2 ?? '';
                        $diameterList2 = array_filter(array_map('trim', explode(',', $diameters2)));
                    @endphp

                    @foreach ($diameterList2 as $value1)
                        <td>{{ $value1 }}</td>
                    @endforeach
                </tr>

                {{-- Quantity 2 Values --}}
                <tr>
                    @php
                        $quantities2 = $invoice->quantity2 ?? '';
                        $quantityList2 = array_filter(array_map('trim', explode(',', $quantities2)));
                        $total2 = 0;
                    @endphp

                    @foreach ($quantityList2 as $value2)
                        <td>{{ $value2 }}</td>
                        @php $total2 += (float) $value2; @endphp
                    @endforeach

                    <td style="font-weight:500">{{ $total2 }}</td>
                </tr>
            </table>
        </div>
    </td>
@else
    <td colspan="5" class="Diameter-1">
        <div class="Diameter-2-container" style="height:70px;">
            <div class="Diameter-2">
                <strong class="rp">Notes:</strong>
                <span style="font-size:10px;">
                    {{ $invoice->notes }}
                </span>
            </div>
        </div>
    </td>
@endif
</tr>
                    @if ($invoice->diameter_name2 !== '0' && $invoice->quantity2 !== null && !empty($invoice->notes))
                        <tr>
                            <td colspan="6" class="Diameter-1"
                                style="height: 30px; vertical-align: top; line-height: 1.2; padding-top: 1px; font-size: 10px;">
                                <strong>Notes:</strong> {{ $invoice->notes }}
                            </td>
                        </tr>
                    @else
                        <tr class="hidden-element">
                            <td colspan="5"></td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <table class="items-table mb-0" style="width:100%; border-collapse:collapse; text-align:left;">
                <tr class="dot">
                    <th style="width:5%; text-align:center;">SR No.</th>
                    <th style="width:55%;" colspan="4">Colour Name</th>
                    <th style="width:10%;">Roll</th>
                    <th style="width:15%;">Weight</th>
                    <th style="width:10%;">Rate</th>
                    <th style="width:13%;">Total Amount</th>
                    
                </tr>

                @foreach ($invoice_products as $index => $invoice_product)
                    <tr>
                        <td class="romov1" style="text-align:center;">{{ $index + 1 }}</td>
                        <td class="romov1" colspan="4" style="text-align:left;padding-left:5px;">
                            {{ $invoice_product->product_name }}</td>
                        <td class="romov1" style="text-align:center;">{{ $invoice_product->roll }}</td>
                        <td class="romov1" style="text-align:right;">
                            {{ number_format($invoice_product->weight, 3) }}</td>
                        <td class="romov1" style="text-align:center;">{{ $invoice_product->price }}</td>
                        <td class="romov1" style="text-align:right;">
    {{ bcdiv($invoice_product->total_amount, '1', 2) }}
</td>

                        <!--<td class="romov1" style="text-align:right;">-->
                        <!--    {{ number_format(floor($invoice_product->total_amount * 100) / 100, 2, '.', '') }}-->
                        <!--</td>-->

<!--<td class="romov1" style="text-align:right;">    Old Amount Field--> 
<!--                            {{ number_format($invoice_product->total_amount, 2) }}</td>-->


                    </tr>
                @endforeach
                <tr>
                    <td colspan="1" class="romov2"></td>
                    <td colspan="4" class="romov5"><strong></strong></td>
                    <td class="romov1"></td>
                    <td class="romov1"></td>
                    <td class="romov1"></td>
                    @foreach ($invoice_data as $invoice)
                        <td class="romov1" style="text-align:right; border-top: 2px solid #000;font-size:15px">
                            {{-- Display + or - sign automatically --}}
                            <strong>
                                {{ number_format($invoice->before_discount, 2) }}
                            </strong>
                        </td>
                    @endforeach
                </tr>
                @php
                    $totalRows = $invoice->tax_invoice ? 18 : 25;
                    $recordCount = count($invoice_products);
                    $emptyRows = $totalRows - $recordCount;
                @endphp

                @for ($i = 0; $i < $emptyRows; $i++)
                    <tr>
                        <td class="romov1">&nbsp;</td>
                        <td class="romov1" colspan="4">&nbsp;</td>
                        <td class="romov1">&nbsp;</td>
                        <td class="romov1">&nbsp;</td>
                        <td class="romov1">&nbsp;</td>
                        <td class="romov1">&nbsp;</td>
                    </tr>
                @endfor

                {{-- Discount Row --}}
                @if (!empty($invoice->discount_rate) && $invoice->discount_rate > 0)
                    @php
                        $discountAmount = bcdiv(
                            bcmul($invoice->before_discount, $invoice->discount_rate, 4),'100', 2);

                    @endphp
                    <tr>
                        <td colspan="1" class="romov2"></td>
                        <td colspan="4" class="romov5"><strong>Cash Discount
                                {{ number_format($invoice->discount_rate, 1) }}%</strong></td>
                        <td class="romov2"></td>
                        <td class="romov2"></td>
                        <td class="romov2"></td>
                        @foreach ($invoice_data as $invoice)
                            <td class="romov2" style="text-align:right;">
                                <strong>-{{ number_format($discountAmount, 2) }}</strong>
                                <hr>
                            </td>
                        @endforeach
                    </tr>
                @endif
                
                {{-- Before Tax --}}
                @if (!empty($invoice->discount_rate) && $invoice->discount_rate > 0)
                @php
                    // 1. Total before discount (exact, truncate)
                    $beforeDiscount = bcdiv($invoice->before_discount, '1', 2);
                
                    // 2. Discount amount (truncate, no rounding)
                    $discountAmount = bcdiv(
                        bcmul($beforeDiscount, $invoice->discount_rate, 4),
                        '100',
                        2
                    );
                
                    // 3. Before tax amount (FINAL)
                    $beforeTaxAmount = bcsub($beforeDiscount, $discountAmount, 2);
                @endphp
                
                <tr>
                    <td colspan="1" class="romov2"></td>
                    <td colspan="4" class="romov5"><strong>Before Tax Amount</strong></td>
                    <td class="romov2"></td>
                    <td class="romov2"></td>
                    <td class="romov2"></td>
                
                    <td class="romov2" style="text-align:right;">
                        <strong>{{ $beforeTaxAmount }}</strong>
                    </td>
                </tr>
                @endif


                {{-- GST Section - Conditionally hidden based on tax_invoice flag --}}
                @if ($invoice->tax_invoice)
                    @if ($gstType === 'CGST/SGST')
                        <tr>
                            <td colspan="1" class="romov2"></td>
                            <td colspan="4" class="romov5"><strong>CGST 2.5%</strong></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            @foreach ($invoice_data as $inv)
                                <td class="romov2" style="text-align:right;">
                                    <strong>{{ number_format($inv->cgst, 2) }}</strong>
                                </td>
                            @endforeach

                        </tr>
                        <tr>
                            <td colspan="1" class="romov2"></td>
                            <td colspan="4" class="romov5"><strong>SGST 2.5%</strong></td>
                            <td colspan="1" class="romov2"></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            @foreach ($invoice_data as $inv)
                                <td class="romov2" style="text-align:right;">
                                    <strong>{{ number_format($inv->sgst, 2) }}</strong>
                                </td>
                            @endforeach

                        </tr>
                    @else
                        <tr>
                            <td colspan="1" class="romov2"></td>
                            <td colspan="4" class="romov5"><strong>IGST 5.0%</strong></td>
                            <td colspan="1" class="romov2"></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            @foreach ($invoice_data as $inv)
                                <td class="romov2" style="text-align:right;">
                                    <strong>{{ number_format($inv->igst, 2) }}</strong>
                                </td>
                            @endforeach

                        </tr>
                    @endif
                @endif
                {{-- Round Off Row --}}
                <tr>
                    <td colspan="1" class="romov2"></td>
                    <td colspan="4" class="romov5"><strong>Round Off</strong></td>
                    <td class="romov2"></td>
                    <td class="romov2"></td>
                    <td class="romov2"></td>
                    @foreach ($invoice_data as $invoice)
                        <td class="romov2" style="text-align:right;">
                            {{-- Display + or - sign automatically --}}
                            <strong>
                                @if($invoice->round_off > 0)
                                    +{{ number_format($invoice->round_off, 2) }}
                                @else
                                    {{ number_format($invoice->round_off, 2) }}
                                @endif
                            </strong>
                        </td>
                    @endforeach
                </tr>

                {{-- Final Total --}}
                <tr class="total-row">
                    <td></td>
                    <td colspan="4"><strong>Total</strong></td>
                    <td><strong>{{ $totalRoll }}</strong></td>
                    <!--{{-- show user-entered total weight from invoice record --}}-->
                    @php
                        $inv = is_array($invoice_data) ? ($invoice_data[0] ?? null) : $invoice_data->first() ?? null;
                    @endphp
                    <td style="text-align:center !important"><strong>{{ number_format($inv->total_weight ?? 0, 3) }} Kgs</strong></td>
                    <td></td>
                    @foreach ($invoice_data as $invoice)
                        <td style="text-align:right;">
                            <strong>
                                    {{ number_format($invoice->after_Tax_Amount, 2) }}
                                
                            </strong>
                        </td>
                    @endforeach
                </tr>
            </table>

            <div class="tax-amount-in-words" style="margin-bottom: 0px;">
                <table>
                    <h4 class="folr">HSN code :<span>9988211</span></h4>
                    <tr class="folr-1">
                        <th>Amount (in words)</th>
                        <th>{{ $amountInWords }}</th>
                    </tr>
                </table>
            <!--</div>-->

            <!--<div class="declaration" style="margin-top:10px ">-->
                <p> <strong style="margin-left: 2px">Declaration :</strong> </p>
                <p class="endt1">We declare that this invoice shows the actual price of the goods described <br> and
                    that all
                    particulars are true and correct.</p>

                @if (!$isWithoutTax)
                    <div class="invoice-footer" style="margin-top: 0px;position: left:5px;">
                        <p class="endt" style="text-align: right;">for Zedess Dyeing Ahmedabad</p>
                        <p class="endt" style="text-align: right;margin-top:30px">Authorised Signatory</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="invoice-footer1"
            style="position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); width: 100%; text-align: center;">
            <h5>SUBJECT TO AHMEDABAD JURISDICTION</h5>
            <h6>This is a Computer Generated Document</h6>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
    </script>
</body>

</html>
