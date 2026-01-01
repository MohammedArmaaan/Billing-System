<!DOCTYPE html>
<html>
<head>
    <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{ asset('public/images/logo-black.png') }}" type="image/png"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <title>Tax Invoice</title>
    <style>
        /* Your existing CSS remains exactly the same */
        *{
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
            border: 1px solid #dddddd;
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
            border: navajowhite;
        }

        .bod {
            border: 1px solid;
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
            text-align: end;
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
                text-align: end;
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
        .container{
            padding: 0px 20px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th, .items-table td {
            border: 1px solid #ddd;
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
            <h2>DELIVERY CHALLAN</h2>
            <h5 style="text-align:right"> (ORIGINAL FOR CONSIGNEE) </h5>
        </div>

        <div class="bod">
            <table class="details-table">
                <tbody>
                    <tr>
                        <td rowspan="3" class="contact-info">
                            <div class="company-name"><strong>Zedess Dyeing</strong></div>
                            <div class="address">
                                Plot No.73/7,Canal Road, Nr.Gulabnagar, Sewage Farm-Gayaspur Road
                                Beherampura, Pincode 380022
                            </div>
                            <div class="location">
                                <span class="label"></span> Ahmedabad
                                <span class="label"></span> Gujarat
                            </div>
                            <div class="contact">
                                <span class="label"></span>1234567890
                            </div>
                            <div class="gst">
                                <span class="label"></span>24AKEPB2310C1ZA
                            </div>
                        </td>

                        <!-- REMOVED THE FOREACH LOOP - using direct object access -->
                        <!--<td colspan="1"><strong class="rp">Invoice No.</strong><br> {{ $invoice_data->id }}</td>-->
                        <td colspan="2"><strong class="rp">DC No.</strong><br> {{ $invoice_data->dc_number }}</td>
                        <td colspan="2"><strong class="rp">Date</strong><br> {{ \Carbon\Carbon::parse($invoice_data->invoice_date)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td colspan="2"><strong class="rp">Quality</strong><br> {{ $invoice_data->quality }}</td>
                        <td colspan="2"><strong class="rp" >Marking</strong><br> {{ $invoice_data->marking }}</td>
                    </tr>
                    <tr>
                        <td  colspan="3"><strong class="rp">Knitting</strong><br> {{ $invoice_data->knitting }}</td>
                        <td>
                            <strong class="rp">
                                @if($invoice_data->comp)
                                    Compact
                                @elseif($invoice_data->cal)
                                    Calendar
                                @else
                                    Not selected
                                @endif
                            </strong><br>
                            <span>Value: {{ $invoice_data->comp_cal_cm }}</span>
                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" class="buyer-info">
                            <div class="buyer-title"><strong>Buyer (Bill to)</strong></div>
                            <div class="buyer-detail">
                                <span class="label">{{ $invoice_data->client->client_firmName }}</span>
                            </div>
                            <div class="buyer-detail">
                                <span class="label"></span> {{ $invoice_data->client->client_address }}
                            </div>
                            <div class="buyer-detail">
                                <span class="label"></span> {{ $invoice_data->client->client_city }}
                                <span class="label"></span> {{ $invoice_data->client->client_state }}
                            </div>
                            <div class="buyer-detail">
                                <span class="label"></span>{{ $invoice_data->client->client_phoneNumber }}
                            </div>
                            <div class="buyer-detail">
                                <span class="label"></span>{{ $invoice_data->client->client_gstNo }}
                            </div>
                        </td>

                        <td colspan="4" class="Diameter-1">
                            @php
                                $total = 0;
                            @endphp

                            <div class="Diameter-2-container">
                                <div class="Diameter-2" >
                                    <strong class="rp" style="width:100%;">Diameter (  {{ $invoice_data->diameter_name1 }} )</strong>
                                </div>
                                 <!-- Dynamic table for diameter values -->
                            <table style="width:100%; font-size: 8px" >
                                <tr>
                                    @foreach(explode(',', $invoice_data->daimeter1) as $value1)
                                        <td>{{ $value1 }}</td>
                                    @endforeach
                                </tr>
                                <tr>
                                    @php
                                        $total2 = 0;
                                    @endphp
                                    
                                    @foreach(explode(',', $invoice_data->quantity1) as $value2)
                                        <td>{{ $value2 }}</td>
                                        @php
                                            $total2 += (float) $value2;
                                        @endphp
                                    @endforeach

                              <td style="font-weight: 500">{{ $total2 }}</td>
                                </tr>
                            </table>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        @if ($invoice_data->diameter_name2 !== "0" && $invoice_data->quantity2 !== null)
                            <td colspan="4" class="Diameter-1">
                                <div class="Diameter-2-container">
                                    <div class="Diameter-2">
                                        <strong class="rp" style="width:100%;">Diameter ({{ $invoice_data->diameter_name2 }})</strong>
                                    </div>

                                    <!-- Dynamic table for diameter2 and quantity2 values -->
                                    <table style="width:100%; font-size: 8px;">
                                        <tr>
                                            @foreach(explode(',', $invoice_data->daimeter2) as $value1)
                                                <td>{{ $value1 }}</td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            @php
                                                $total2 = 0;
                                            @endphp

                                            @foreach(explode(',', $invoice_data->quantity2) as $value2)
                                                <td>{{ $value2 }}</td>
                                                @php
                                                    $total2 += (float)$value2;
                                                @endphp
                                            @endforeach

                                            <td style="font-weight: 500">{{ $total2 }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </td>
                        @else
                        <td colspan="4" class="Diameter-1">
                            <div class="Diameter-2-container">
                                <div class="Diameter-2">
                                    <strong class="rp" style="width:100%; ">Notes:</strong> <span style="font-size: 10px">
                                        {{ $invoice_data->notes }}  </span>
                                </div>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @if ($invoice_data->diameter_name2 !== "0" && $invoice_data->quantity2 !== null)
                    <tr>
                        <td colspan="5" class="Diameter-1" style="height: 30px; vertical-align: top; line-height: 1.2; padding-top: 1px; font-size: 10px;">
                            <strong>Notes:</strong> {{ $invoice_data->notes }}
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>

           <table class="items-table">
    <tr class="dot">
        <th>SR No.</th>
        <th colspan="3">Colour Name</th>
        <th>Roll</th>
        <th>Weight</th>
        <!-- Rate Removed -->
        <!-- Total Amount Removed -->
    </tr>

    @foreach ($invoice_products as $index => $invoice_product)
        <tr>
            <td class="romov1">{{ $index + 1 }}</td>
            <td class="romov1" colspan="3" style="text-align: left; padding-left: 5px;">{{ $invoice_product->product_name }}</td>
            <td class="romov1">{{ $invoice_product->roll }}</td>
            <td class="romov1" style="text-align: right; padding-right: 5px;">
    {{ number_format($invoice_product->weight, 3) }}
</td>

        </tr>
    @endforeach

    <tr>
        <td class="romov1"></td>
        <td colspan="3" class="romov1"></td>
        <td class="romov1"></td>
        <td class="romov1"></td>
    </tr>

    @php
        $totalRows = 17;
        $recordCount = count($invoice_products);
        $emptyRows = $totalRows - $recordCount;
    @endphp

    @for ($i = 0; $i < $emptyRows; $i++)
    <tr>
        <td class="romov1">&nbsp;</td>
        <td class="romov1" colspan="3">&nbsp;</td>
        <td class="romov1">&nbsp;</td>
        <td class="romov1">&nbsp;</td>
    </tr>
    @endfor

    <tr class="total-row">
        <td colspan="1"></td>
        <td colspan="3">Total</td>
        <td><strong>{{ $totalRoll }}</strong></td>
        <td style="text-align: right; padding-right: 5px;" ><strong>{{ number_format($totalWeight, 3) }}</strong></td>
    </tr>
</table>

            

  <div class="row">


            <div class="col-lg-10" style="text-align:right;  margin-right: 60px; width:95%" >
                <h5> <i>E.& O.E</i></h5>
            </div>
        </div>
    <table style="width:100%; border-collapse:collapse; margin-top:5px;">
    <tr>
        <!-- Left side -->
        <td style="border:1px solid #000; width:50%; padding:10px; vertical-align:top;">
            <h6 style="margin:0;">Recd. in Good Condition</h6>
        </td>

        <!-- Right side -->
        <td style="border:1px solid #000; width:50%; padding:10px; vertical-align:top; ">
             <h6 style="margin:0; text-align:right;  padding-bottom:25px;">for Zedess Dyeing, Ahmedabad</h6>
          <!--<p style="text-align:right; margin:0; padding-bottom:20px;"></p>-->
    <p style="text-align:right; margin:0;">Authorised Signatory</p>
        </td>
    </tr>
</table>

        </div>

        <div class="invoice-footer1">
            <h5>SUBJECT TO AHMEDABAD JURISDICTION</h5>
            <h6>This is a Computer Generated Document</h6>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
        crossorigin="anonymous"></script>
</body>
</html>