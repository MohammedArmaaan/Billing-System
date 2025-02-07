<!DOCTYPE html>
<html>

<head>
    <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{ asset('images/logo-black.png') }}" type="image/png"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <title>Tax Invoice</title>
    <style>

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
            /* margin-top: 20px; */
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
            border: 1px solid #dddddd;
            /* padding: 3px; */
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

        /* table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th.colspan-2 {
            text-align: center;
        } */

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

        /* td.hait {

            height: 113px;
            display: flex;
            align-items: baseline;
            border: none;
        } */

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
                /* display: flex; */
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

        /* strong.rp {
            display: flex;
        } */
        td.rom {
            /* display: flex; */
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
    justify-content: space-between; /* Adjust based on your needs */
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
        width: 100%; /* Make the table full width */
        border-collapse: collapse; /* Merge borders */
    }

    .items-table th, .items-table td {
        border: 1px solid #ddd; /* Border for table cells */
        padding: 0px; /* Padding inside cells */
        text-align: center; /* Center align text */
    }

    .items-table th {
        background-color: #f2f2f2; /* Light grey background for header */
        font-weight: bold; /* Bold text for header */
    }

    .dot {
        background-color: #eaeaea; /* Optional: background color for the first row */
    }

    .total-row {
        font-weight: bold; /* Bold text for total row */
        background-color: #f9f9f9; /* Light background for total row */
    }

    .romov1 {
        /* Additional styling for .romov1 if needed */
    }

    .romov2 {
        /* Additional styling for .romov2 if needed */
    }

    .romov5 {
        /* Additional styling for .romov5 if needed */
    }

    .romo {
        /* Additional styling for total column */
    }

    </style>
</head>

<body>
    <div class="container">


        <div class="invoice-header">
            @if($duplicate)
                <h2>Duplicate Invoice</h2>
            @elseif($isWithoutTax)
                <h2>Duplicate Invoice</h2>
            @else
                <h2>Tax Invoice</h2>
            @endif
        </div>



        <div class="bod" >
            <table class="details-table">
                <tbody>
                    <tr>
                        <td rowspan="3" class="contact-info">
                            <div class="company-name"> <strong>Zedess Dyeing</strong></div>
                            <div class="address">
                                Plot No.73/7,Canal Road,  Nr.Gulabnagar,Sewage Farm-Gayaspur Road
                                Beherampura,
                            </div>
                            <div class="location">
                                <span class="label"></span> Ahmedabad
                                <span class="label"></span> Gujarat
                            </div>
                            <div class="contact">
                                <span class="label"></span>1234567890
                            </div>
                            <div class="gst">
                                <span class="label"></span>29AAFFC8126N1ZZ
                            </div>
                        </td>

                    @foreach ($invoice_data as $invoice)
                        <td colspan="1"><strong class="rp">Invoice No.</strong><br> {{ $invoice->id }}</td>
                        <td><strong class="rp">DC No.</strong><br> {{ $invoice->dc_number }}</td>
                        <td colspan="2"><strong class="rp">Dated</strong><br> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td colspan="2"><strong class="rp">Quality</strong><br> {{ $invoice->quality }}</td>
                        <td colspan="2"><strong class="rp" >Marking</strong><br> {{ $invoice->marking }}</td>

                    </tr>
                    <tr>
                        <td  colspan="3"><strong class="rp">Knitting</strong><br> {{ $invoice->knitting }}</td>
                        <td>
                            <strong class="rp">
                                @if($invoice->comp)
                                    Compact
                                @elseif($invoice->cal)
                                    Calendar
                                @else
                                    Not selected
                                @endif
                            </strong><br>

                            <!-- You can also display comp_cal_cm value or other related data here if needed -->
                            <span>Value: {{ $invoice->comp_cal_cm }}</span>
                        </td>

                    </tr>

                    @endforeach
                    <tr>
                        <td rowspan="2" class="buyer-info">
                            <div class="buyer-title"><strong>Buyer (Bill to)</strong></div>
                            <div class="buyer-detail">
                                <span class="label">{{ $invoice->client->client_firmName }}</span>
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
                        </td>

                        <td colspan="4" class="Diameter-1">

                            @php
                                $total = 0; // Initialize the total variable
                            @endphp

                            <div class="Diameter-2-container">
                                <div class="Diameter-2" >
                                    <strong class="rp" style="width:100%;">Diameter (  {{ $invoice->diameter_name1 }} )</strong>
                                    {{-- <br><strong class="rp"><br>Quality</strong> --}}
                                </div>
                                 <!-- Dynamic table for diameter values -->
                            <table style="width:100%; font-size: 8px" >
                                <tr>
                                    @foreach(explode(',', $invoice->daimeter1) as $value1) <!-- Assuming daimeter_values1 is comma-separated -->
                                        <td>{{ $value1 }}</td> <!-- Render each value from daimeter_values1 -->


                                    @endforeach
                                </tr>
                                <tr>
                                    @foreach(explode(',', $invoice->quantity1) as $value2) <!-- Assuming daimeter_values2 is comma-separated -->
                                        <td>{{ $value2 }}</td> <!-- Render each value from daimeter_values2 -->
                                        @php
                                            $total += $value2; // Add the current value to the total
                                        @endphp

                                    @endforeach

                                        <!-- Add the Total box at the end -->
                              <td style="font-weight: 500">{{ $total }}</td>
                                </tr>
                            </table>
                            </div>
                        </td>

                    </tr>
                    <tr>
                        @if ($invoice->diameter_name2 !== "0" && $invoice->quantity2 !== null)
                            <td colspan="4" class="Diameter-1">
                                <div class="Diameter-2-container">
                                    <div class="Diameter-2">
                                        <strong class="rp" style="width:100%;">Diameter ({{ $invoice->diameter_name2 }})</strong>
                                    </div>

                                    <!-- Dynamic table for diameter2 and quantity2 values -->
                                    <table style="width:100%; font-size: 8px;">
                                        <tr>
                                            <!-- Loop through diameter2 values -->
                                            @foreach(explode(',', $invoice->daimeter2) as $value1)
                                                <td>{{ $value1 }}</td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <!-- Initialize total for second set -->
                                            @php
                                                $total2 = 0;
                                            @endphp

                                            <!-- Loop through quantity2 values -->
                                            @foreach(explode(',', $invoice->quantity2) as $value2)
                                                <td>{{ $value2 }}</td>
                                                @php
                                                    $total2 += (float)$value2; // Add quantity to total for second set
                                                @endphp
                                            @endforeach

                                            <!-- Add the total for the second set at the end -->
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
                                        {{ $invoice->notes }}  </span>
                                </div>

                            </div>
                        </td>

                        @endif

                    </tr>
                    @if ($invoice->diameter_name2 !== "0" && $invoice->quantity2 !== null)
                    <tr>
                        <td colspan="5" class="Diameter-1" style="height: 30px; vertical-align: top; line-height: 1.2; padding-top: 1px; font-size: 10px;">
                            <strong>Notes:</strong> {{ $invoice->notes }}
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>

            <table class="items-table">
                <tr class="dot">
                    <th>SR No.</th>
                    <th colspan="2">Colour Name</th>
                    <th>Roll/Lump</th>
                    <th>Weight</th>
                    <th>Rate</th>
                    <th>Dis</th>
                    <th>Total Amount</th>
                </tr>

                @foreach ($invoice_products as $index => $invoice_product)
                    <tr>
                        <td class="romov1">{{ $index + 1 }}</td>
                        <td class="romov1" colspan="2">{{ $invoice_product->product_name }}</td>
                        <td class="romov1">{{ $invoice_product->roll }}</td>
                        <td class="romov1">{{ $invoice_product->weight }}</td>
                        <td class="romov1">{{ $invoice_product->price }}</td>
                        <td class="romov1"></td>
                        <td class="romov1">{{ $invoice_product->total_amount }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td class="romov1"></td>
                    <td colspan="2" class="romov1"></td>
                    <td class="romov1"></td>
                    <td class="romov1"></td>
                    <td class="romov1"></td>
                    <td class="romov1"></td>
                    @foreach ($invoice_data as $invoice)
                        <td class="romo"><strong>{{ $invoice->before_Tax_Amount }}</strong></td>
                    @endforeach
                </tr>
@php
    // Total number of rows we want to display
    $totalRows = 22;
    // Count the number of product records
    $recordCount = count($invoice_products);
    // Calculate the number of empty rows needed
    $emptyRows = $totalRows - $recordCount;
@endphp

  <!-- Add empty rows if fewer than 22 product records -->
  @for ($i = 0; $i < $emptyRows; $i++)
  <tr>
      <td class="romov1">&nbsp;</td>
      <td class="romov1" colspan="2">&nbsp;</td>
      <td class="romov1">&nbsp;</td>
      <td class="romov1">&nbsp;</td>
      <td class="romov1">&nbsp;</td>
      <td class="romov1">&nbsp;</td>
      <td class="romov1">&nbsp;</td>
  </tr>
  @endfor


                @if ($invoice->tax_invoice) <!-- Check if it is a tax invoice -->
                    @if ($gstType === 'CGST/SGST')
                        <tr>
                            <td colspan="1" class="romov2"></td>
                            <td colspan="2" class="romov5"><strong>CGST 2.5%</strong></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            @foreach ($invoice_data as $invoice)
                                <td class="romov2"><strong>{{ $invoice->cgst }}</strong></td>
                            @endforeach
                        </tr>

                        <tr>
                            <td colspan="1" class="romov2"></td>
                            <td colspan="2" class="romov5"><strong>SGST 2.5%</strong></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            @foreach ($invoice_data as $invoice)
                                <td class="romov2"><strong>{{ $invoice->sgst }}</strong></td>
                            @endforeach
                        </tr>
                    @else
                        <tr>
                            <td colspan="1" class="romov2"></td>
                            <td colspan="2" class="romov5"><strong>IGST 5.0%</strong></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            <td class="romov2"></td>
                            @foreach ($invoice_data as $invoice)
                                <td class="romov2"><strong>{{ $invoice->igst }}</strong></td>
                            @endforeach
                        </tr>
                    @endif
                @endif

                <tr class="total-row">
                    <td colspan="1"></td>
                    <td colspan="2">Total</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    @foreach ($invoice_data as $invoice)
                        <td>
                            <strong>
                                @if ($invoice->tax_invoice) <!-- Check if it is a tax invoice for total -->
                                    {{ $invoice->after_Tax_Amount }}
                                @else
                                    {{ $invoice->before_Tax_Amount }}
                                @endif
                            </strong>
                        </td>
                    @endforeach
                </tr>
            </table>



            <div class="tax-amount-in-words">
                <table>
                    <h4 class="folr">HSN code :<span>9988211</span></h4>

                    <tr class="folr-1">
                        <th>Tax Amount (in words)</th>
                        <th>{{ $amountInWords }}</th>
                    </tr>
                </table>
            </div>

            <div class="declaration">

                <p> <strong>Declaration :</strong> </p>
                <p class="endt1">We declare that this invoice shows the actual price of the goods described and that all
                    particulars
                    are
                    true and correct.</p>

            </div>

            <div class="invoice-footer">
                <p class="endt" style="text-align: right;">for Surabhi Hardwares, Bangalore</p>
                <p class="endt" style="text-align: right;">Authorised Signatory</p>
            </div>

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
