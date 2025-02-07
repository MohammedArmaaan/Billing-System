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
/*
        td.romov {
            height: 153px;
            border-bottom: none;
            border-top: none;
            text-align: end;
        } */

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
                /* margin: 5px 0px; */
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
                /* margin: 2px; */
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
            height: 50px !important;
            border: none;
            align-items: normal;
            float: left;
            width: 100%;
        }

        p.endt {
            font-size: 12px;
            font-weight: 600;
            margin: 3px 0px;
        }

        p.endt1 {
            /* margin: 2px; */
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
/* td.buyer-info {
    width: 50%;
} */
/* .container{
    padding: 0px 20px;
} */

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
    </style>
</head>

<body>
    <div class="cstem">
        <div class="invoice-header">
            <h2>DELIVERY CHALLAN</h2>

            <h4 style="text-align: right">( ORIGINAL FOR CONSIGNEE)</h4>
        </div>

        <div class="bod">
            <table class="details-table">

                <tbody>
                    <tr>
                        <td rowspan="3" class="contact-info" style="width: 400PX">
                            <div class="company-name"> <strong>SNM</strong></div>
                            <div class="address">
                                Shop no 324 Third floor
                            </div>
                            <div class="location">
                                <span class="label">City:</span> Ahmedabad
                                <span class="label">State:</span> Gujarat
                            </div>
                            <div class="contact">
                                <span class="label">Contact No:</span> 7878371783
                            </div>
                            <div class="gst">
                                <span class="label">GST No:</span> 29AAFFC8126N1ZZ
                            </div>
                        </td>
                        <td> <strong class="rp">Delivery  Notes
                            No.</strong><br>SHB/456/20</td>
                        <td><strong class="rp">Dated</strong> <br>20-Dec-20</td>
                    </tr>
                    <tr>
                        <!-- <td> <strong> Quality</strong>

                        </td> -->
                        <!-- <td><strong class="rp">Kniting</strong><span> <br> Kniting</span></td> -->
                          <td></td>
                        <td><strong class="rp">Mode/Terms of Payment</strong><span> <br> Marking</span></td>


                    </tr>
                    <tr>

                        <td>
                            <span>Reference No. & Date.</span><br>

                            <!-- <strong class="rp">Reference No. & Date.</strong> -->
                        </td>
                        <td>
                            <span>Other References</span> <br>
                            <!-- <strong class="rp">Compact / Calendar</strong> -->
                        </td>
                    </tr>



                    <tr>
                        <td rowspan="4" class="buyer-info" style="width: 400PX">
                            <div class="buyer-title"><strong>Buyer (Bill to)</strong></div>
                            <div class="buyer-detail">
                                <span class="label">Name:</span> SNM
                            </div>
                            <div class="buyer-detail">
                                <span class="label">Address:</span> Shop no 324 Third floor, Shop no 324 Third floor Shop no 324 Third floor Shop no 324 Third floor Shop no 324 Third floor
                            </div>
                            <div class="buyer-detail">
                                <span class="label">City:</span> Ahmedabad
                                <span class="label">State:</span> Gujarat
                            </div>
                            <div class="buyer-detail">
                                <span class="label">Contact No:</span> 7878371783
                            </div>
                            <div class="buyer-detail">
                                <span class="label">GST No:</span> 29AAFFC8126N1ZZ
                            </div>
                        </td>

                        <td><strong class="rp">Buyer's Order No.</strong>
                          <span class="label">TELEPHONIC</span>
                        </td>
                        <td><strong class="rp">Dated</strong>
                            <span> <br> 27-Apr-24</span>
                        </td>
                    </tr>
                    <tr>
                        <!-- <td> <strong> Quality</strong>

                        </td> -->
                        <td><strong class="rp">Dispatch Doc No.</strong>
                            <span> <br> 234/24-25</span>
                        </td>
                        <td>
                        </td>

                    </tr>
                    <tr>
                        <!-- <td> <strong> Quality</strong>

                        </td> -->
                        <td><strong class="rp">Dispatched through</strong>
                            <span> <br>TEMPO</span>
                        </td>
                        <td><strong class="rp" >Destination</strong>
                            <span> <br>AHMEDABAD</span>
                        </td>


                    </tr>
                    <!-- <tr>
                        <td colspan="" class="hait"> <b>Terms of delivery</b> </td>
                    </tr> -->



                    <tr>
                        <td colspan="2" class="rom" style="vertical-align: top;"><strong class="rp1">Terms of Delivery</strong>


                    </tr>
                </tbody>
            </table>


            <table class="items-table">
                <tr class="dot">
                    <th>SR No.</th>
                      <th>No. & Kind of Pkgs.</th>
                    <th class="wot">Description of Goods</th>

                    <th>HSN/SAC</th>
                    <th>Quality</th>
                    <!-- <th>RATE</th> -->
                    <!-- <th>Price</th> -->


                    <!-- <th>Total Amount</th> -->
                </tr>
                <tr>
                    <td class="romov1">1</td>
                    <td class="romov1">12MM**</td>
                    <td class="romov1">1005</td>
                    <td class="romov1">7 No</td>
                    <td class="romov1">500.00</td>
                    <!-- <td class="romov1">8</td> -->
                    <!-- <td class="romov2">50</td> -->

                    <!-- <td class="romov1"> <strong>3,500.00</strong> </td> -->
                </tr>
                <tr>
                    <td class="romov1">2</td>
                    <td class="romov1">12MM**</td>
                    <td class="romov1">1005</td>
                    <td class="romov1">7 No</td>
                    <td class="romov1">500.00</td>
                    <!-- <td class="romov1">5</td> -->
                    <!-- <td class="romov2">55</td> -->
                    <!--
                    <td class="romov1"> <strong>3,500.00</strong> </td> -->

                </tr>
                <tr>
                    <td class="romov1">3</td>
                    <td class="romov1">12MM**</td>
                    <td class="romov1">1005</td>
                    <td class="romov1">7 No</td>
                    <td class="romov1">500.00</td>
                    <!-- <td class="romov1">30</td> -->
                    <!-- <td class="romov2">52</td> -->

                    <!-- <td class="romov1"> <strong>3,500.00</strong> </td> -->

                </tr>
                <tr>
                    <td class="romov1"></td>
                    <td class="romov1"></td>
                    <td class="romov1"></td>
                    <td class="romov1"></td>
                    <td class="romov1"></td>
                    <!-- <td class="romov1"></td> -->
                    <!-- <td class="romov2"></td> -->

                    <!-- <td class="romo"><strong>10,500.00</strong></td> -->
                </tr>
                <tr>
                    <td colspan="1" class="romov"></td>
                    <td colspan="1" class="romov"></td>
                    <td class="romov2"></td>
                    <td class="romov2"></td>
                    <td class="romov2"></td>
                    <!-- <td class="romov2"></td> -->
                    <!-- <td class="romov2"></td> -->

                    <!-- <td class="romov2"></td> -->

                </tr>

                <tr>
                    <td colspan="1" class="romov2"></td>
                    <!-- <td colspan="1" class="romov5"> <strong>CGST 2.5%</strong></td> -->
                    <td class="romov2"></td>
                    <td class="romov2"></td>
                    <td class="romov2"></td>
                    <!-- <td class="romov2"></td> -->

                    <!-- <td class="romov2"></td> -->

                    <!-- <td class="romov2"><strong>315.00</strong></td> -->


                </tr>

                <tr>
                    <td colspan="1" class="romov2"></td>
                    <!-- <td colspan="1" class="romov5"> <strong>SGST 2.5%</strong></td> -->
                    <td class="romov2"></td>
                    <td class="romov2"></td>
                    <td class="romov2"></td>
                    <!-- <td class="romov2"></td> -->
                    <!-- <td class="rol"></td> -->
                    <!-- <td class="romov2"><strong>315.00</strong></td> -->


                </tr>

                <tr class="total-row">
                    <td colspan="1"></td>

                    <td></td>
                    <td>Total</td>
                    <td></td>
                    <td></td>
                    <!-- <td></td> -->
                    <!-- <td class="romov2"></td> -->

                    <!-- <td>₹ 4,130.00</td> -->
                </tr>
            </table>
          <div class="row">


            <div class="col-lg-12 folrgo">
                <h5> <i>E.& O.E</i></h5>
            </div>
        </div>
            <div class="row">
                <div class="col-lg-6 border-1">
                    <div class="declaration-1">

                        <h6>Recd.in Good Condition</h6>

                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="invoice-footer">
                        <p class="endt" style="text-align: right; margin-right: 30px">for Surabhi Hardwares, Bangalore</p>
                        <p class="endt" style="text-align: right; margin-right: 30px">Authorised Signatory</p>
                    </div>
                </div>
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
