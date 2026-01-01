<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('public/images/logo-black.png') }}" type="image/png" />

    <title>Add Invoice</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!--<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">-->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <style>
        /* Saare styles waise hi rahenge... */
        .hidden {
            display: none;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="checkbox"] {
            margin-bottom: 10px;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        .form-group input {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .form-group input:focus {
            border-color: #007bff;
            outline: none;
        }

        .submit-button {
            text-align: center;
        }

        .submit-button button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-button button:hover {
            background-color: #0056b3;
        }

        .footer {
            text-align: center;
            padding: 20px;
            background-color: #333;
            color: #fff;
        }

        .footer .social-icons a {
            margin: 0 10px;
            color: #fff;
            text-decoration: none;
        }

        .footer .footer-text {
            margin: 0;
        }

        input.tax_invoice {
            width: 4%;
            height: 15px;
        }

        .form-group.vol {
            display: flex;
        }

        .hidden {
            display: none;
        }

        input#shipping_new_address {
            width: 3%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        input#default_address {
            width: 3%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .form-group.add {
            display: flex;
            align-items: baseline;
        }

        .radio-container {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .radio-container label {
            margin-right: 40px;
        }

        .inline-input {
            display: flex;
            align-items: center;
            margin-top: 10px;
        }

        /* Updated table styling for mobile responsiveness */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }

        /* Mobile-specific styles */
        @media screen and (max-width: 768px) {
            .container {
                padding: 20px;
            }

            .form-group input {
                width: calc(100% - 18px);
            }

            .submit-button button {
                width: 100%;
                padding: 12px;
            }

            /* Stack table headers and cells for mobile */
            .table thead {
                display: none;
            }

            .table,
            .table tbody,
            .table tr,
            .table td {
                display: block;
                width: 100%;
            }

            .table tr {
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 4px;
                padding: 10px;
                position: relative;
                background: #f9f9f9;
            }

            .table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                border: none;
                border-bottom: 1px solid #eee;
                padding: 10px;
            }

            .table td:before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                top: 50%;
                transform: translateY(-50%);
                font-weight: bold;
                text-align: left;
                width: 45%;
                white-space: nowrap;
            }

            /* Remove "Product Name" label only */
            .table td[data-label="Product Name"]:before {
                display: none;
            }

            .table td:last-child {
                border-bottom: 0;
            }

            .table td .form-control {
                width: 100%;
                text-align: right;
            }

            /* Adjust delete button position */
            .table td:last-child {
                text-align: center;
                padding-left: 0;
            }

            .table td:last-child:before {
                display: none;
            }

            /* Fix for select elements */
            .table td select.form-control {
                text-align: left;
            }

            /* Remove extra labels from form controls */
            .table td .form-control::before {
                display: none !important;
            }
        }

        /* Desktop styles */
        @media screen and (min-width: 769px) {
            .table td[data-label]::before {
                display: none;
            }
        }
    </style>
</head>

<body>

    @extends('Admin.layouts.main')

    @section('main-container')
        <div class="page-wrapper">
            <div class="page-content">
                <div class="container">
                    <h1>Add Invoice</h1>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('saveInvoice') }}" method="POST">
                            @csrf
                            @if (session()->has('success'))
                                <div class="alert alert-success">
                                    {{ session()->get('success') }}
                                </div>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger">
                                    {{ session()->get('error') }}
                                </div>
                            @endif

                            <div class="form-group position-relative">
                                <label for="firmSearch">Client Firm Name</label>
                                <input type="text" id="firmSearch" name="client_id" class="form-control"
                                    placeholder="Search Client Firm Name">
                                <div id="suggestions" class="list-group position-absolute w-100" style="z-index: 1000;">
                                </div>
                                <input type="hidden" id="client_id" name="client_id">
                                <input type="hidden" id="client_city" name="client_city">
                                <input type="hidden" id="client_state" name="client_state">


                            </div>

                            <div class="form-group">
                                <label for="knitting">Knitting</label>
                                <input type="text" id="knitting" name="knitting" class="form-control"
                                    placeholder="Enter knitting details" required>
                            </div>
                            <div class="form-group">
                                <label for="marking">Marking</label>
                                <input type="text" id="marking" name="marking" class="form-control"
                                    placeholder="Enter marking details" required>
                            </div>
                            <div class="form-group">
                                <label for="invoice_date">Invoice Date</label>
                                <input type="date" id="invoice_date" name="invoice_date" class="form-control"
                                    value="{{ old('invoice_date', date('Y-m-d')) }}" required>
                            </div>

                            <div class="form-group shadow p-3 mb-4 bg-white rounded">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h4 class="mt-4">Diameter Section</h4>
                                    <button type="button" id="add-diameter" class="btn btn-outline-primary">
                                        <i class="fas fa-plus"></i> </button>
                                </div>

                                <div id="diameter-container" class="mt-3">
                                    <div class="diameter-section">
                                        <div class="form-group">
                                            <label for="diameter_name1">Diameter Type Name 1</label>
                                            <input type="text" name="diameter_name1" class="form-control"
                                                placeholder="Enter diameter type name">
                                        </div>

                                        <div class="form-group">
                                            <label for="diameter">Diameter 1</label>
                                            <input type="text" name="daimeter1" class="form-control"
                                                placeholder="Enter diameter">
                                        </div>

                                        <div class="form-group">
                                            <label for="quantity">Quantity 1</label>
                                            <input type="text" name="quantity1" class="form-control"
                                                placeholder="Enter quantity">
                                        </div>
                                    </div>

                                    <div id="heading-placeholder"></div>

                                    <div id="additional-diameters"></div>
                                </div>
                            </div>

                            {{-- i want to implements checkbox for this section --}}
                            <h4>Select any one option:</h4>
                            <div class="radio-container">
                                <label>
                                    <input type="radio" id="comp" name="options" value="comp"
                                        onclick="toggleFields()"> Compact
                                </label>
                                <label>
                                    <input type="radio" id="cal" name="options" value="cal"
                                        onclick="toggleFields()"> Calendar
                                </label>
                                <div id="comp_cal_cm_container" class="hidden inline-input">
                                    <label id="valueLabel" for="comp_cal_cm">Enter value:</label>
                                    <input type="text" id="comp_cal_cm" name="comp_cal_cm">
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <label for="quality">Quality</label>
                                <input type="text" id="quality" name="quality" class="form-control"
                                    placeholder="Enter quality details" required>
                            </div>

                            {{-- <div class="form-group mt-4">
                                <label for="dc_number">DC Number</label>
                                <input type="number" id="dc_number" name="dc_number" class="form-control"
                                    placeholder="Enter dc number" required value="{{ old('dc_number', $newDcNumber) }}">
                            </div> --}}

                            <div class="form-group mt-4">
                                <label for="notes">Notes</label>
                                <textarea id="notes" name="notes" class="form-control" placeholder="Enter notes" rows="4"></textarea>
                            </div>

                            <div class="form-group add mt-5">
                                <input type="radio" id="default_address" name="address_type" value="false"
                                    class="address-option-radio" checked>
                                <label for="default_address">Default Address</label>

                                <input type="radio" id="shipping_new_address" name="address_type" value="true"
                                    class="address-option-radio">
                                <label for="shipping_new_address">Add New Shipping Address</label>
                            </div>

                            <div class="form-group" id="shipping-address-container" style="display: none;">
                                <label for="shipping_name">Buyer Name (Bill To)</label>
                                <input type="text" id="shipping_name" name="shipping_name" class="form-control"
                                    placeholder="Enter buyer name">

                                <label for="shipping_address">Shipping Address</label>
                                <textarea id="shipping_address" name="shipping_address" class="form-control"
                                    placeholder="Enter shipping address details"></textarea>

                                <label for="shipping_city_name" class="form-label mt-3">City</label>
                                <select id="shipping_city_name" name="shipping_city_name" class="form-control">
                                    <option value="">Select City</option>
                                    @foreach ($cities as $city_name)
                                        <option value="{{ $city_name }}">{{ $city_name }}</option>
                                    @endforeach
                                </select>

                                <label for="shipping_city_state" class="form-label mt-3">State</label>
                                <select id="shipping_city_state" name="shipping_city_state" class="form-control">
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state }}">{{ $state }}</option>
                                    @endforeach
                                </select>

                                <label for="shipping_gstNo" class="form-label mt-4">Shipping GST Number</label>
                                <input type="text" id="shipping_gstNo" name="shipping_gstNo"
                                    placeholder="Enter Shipping GST number">

                                <label for="shipping_phoneNumber" class="form-label mt-3">Shipping Phone Number</label>
                                <input type="tel" id="shipping_phoneNumber" name="shipping_phoneNumber"
                                    placeholder="Enter shipping phone number">
                            </div>

                            <div class="row  mt-5">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="total_roll">Total Roll</label>
                                        <input type="number" id="total_roll" name="total_roll" class="form-control"
                                            placeholder="Enter Total Roll" required>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="total_weight">Total Weight</label>
                                        <input type="number" id="total_weight" name="total_weight" class="form-control"
                                            placeholder="Enter Total Weight" required min="0" step="any">
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="product-table" class="table">
                                    <thead>
                                        <tr>
                                            <th>Sr No</th>
                                            <th>Product Name</th>
                                            <th>Roll</th>
                                            <th>Custom Rate</th>
                                            <th>Price</th>
                                            <th>Weight</th>
                                            <th>Total Amount</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td data-label="Sr No">1</td>

                                            <td data-label="Product Name" class="position-relative">
                                                <input type="text" name="product_name[]"
                                                    class="form-control product-search" placeholder="Search Product"
                                                    autocomplete="off">
                                                <div class="suggestions list-group position-absolute w-100"
                                                    style="z-index: 1000;"></div>

<input type="hidden" name="product_id[]" class="product-id">
<input type="hidden" class="product-price">
                                            </td>

                                            <td data-label="Roll">
                                                <input type="number" name="roll[]" class="form-control roll-input"
                                                    required>
                                            </td>

                                            <td data-label="Custom Rate" class="text-center">
                                                <input type="checkbox" name="custom_rate[]" class="custom-rate-checkbox">
                                            </td>

                                            <td data-label="Price">
                                                <input type="tel" name="price[]" class="form-control price-input" readonly>
                                            </td>
                                            <td data-label="Weight">
                                                <div class="d-flex align-items-center">
                                                    <input type="number" name="weight[]"
                                                        class="form-control weight-input" required min="0"
                                                        step="any" readonly>

                                                    <input type="checkbox" class="custom-weight-checkbox ml-2">
                                                </div>
                                            </td>


                                            {{-- <td data-label="Weight">
                                                <input type="number" name="weight[]" class="form-control weight-input"
                                                    required min="0" step="any">
                                                            <input type="checkbox" class="custom-weight-checkbox ml-2">

                                            </td> --}}

                                            <td data-label="Total Amount">
                                                <input type="number" name="total_amount[]"
                                                    class="form-control total-amount-input" readonly>
                                            </td>

                                            <td data-label="Action"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="form-group d-flex align-items-center gap-3">
                                <button type="button" id="add-product-btn" class="btn btn-primary mr-2">
                                    <i class="fas fa-plus"></i> Add Product
                                </button>

                                <button type="button" class="btn btn-success" data-toggle="modal"
                                    data-target="#addProductModal">
                                    <i class="fas fa-box"></i> Add New Product
                                </button>
                            </div>
                            <div class="form-group" id="discount-container">
                                <label for="discount_rate">Discount Rate (%)</label>
                                <input type="number" id="discount_rate" name="discount_rate" class="form-control"
                                    placeholder="Enter discount percentage" min="0" step="any">
                            </div>

                            <div class="form-group">
                                <label for="before_Tax_Amount">Total Amount Without Tax</label>
                                <input type="text" id="before_Tax_Amount" name="before_Tax_Amount"
                                    class="form-control" readonly></input>
                            </div>
                            <!--{{-- NEW SECTION: Invoice Numbers --}}-->
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group hidden" id="gst_invoice_no_container">
                                        <label for="gst_invoice_no">GST Invoice No</label>
                                        <input type="text" id="gst_invoice_no" name="gst_invoice_no" 
                                               class="form-control" readonly 
                                               value="{{ $newGstInvoiceNo }}">
                                    </div>

                                    <div class="form-group" id="invoice_no_container">
                                        <label for="invoice_no">Invoice No</label>
                                        <input type="text" id="invoice_no" name="invoice_no" 
                                               class="form-control" readonly 
                                               value="{{ $newSimpleInvoiceNo }}">
                                    </div>
                                </div>
                            </div>
                            <!--{{-- END NEW SECTION --}}-->

                            {{-- Fields re-ordered for better logic --}}
                            <div class="form-group vol">
                                <label for="show-tax">Tax Invoice</label>
                                <input type="checkbox" name="tax_invoice" id="show-tax" class="tax_invoice">
                            </div>

                            <!--{{-- Added id="dc_number_container" here --}}-->


                            <div class="form-group">
                                <!--{{-- <div class="form-group" id="tax-inputs" class="hidden">-->
                                <!--    <div class="form-group" id="dc_number_container">-->
                                <!--        <label for="dc_number">DC Number</label>-->
                                <!--        <input type="number" id="dc_number" name="dc_number" class="form-control"-->
                                <!--            placeholder="Enter dc number" value="{{ old('dc_number', $newDcNumber) }}">-->
                                <!--    </div> --}}-->
                                <div class="form-group" id="tax-inputs" class="hidden">
                                    <div class="form-group hidden" id="dc_number_container">
                                        <label for="dc_number">DC Number</label>
                                        <input type="number" id="dc_number" name="dc_number" class="form-control"
                                            placeholder="Enter dc number" value="{{ old('dc_number', $newDcNumber) }}">
                                    </div>

                                    <div id="cgst-sgst-group" class="hidden">
                                        <label for="cgst">CGST</label>
                                        <input type="number" id="cgst" name="cgst" class="form-control"
                                            placeholder="Enter CGST rate" readonly><br>

                                        <label for="sgst">SGST</label>
                                        <input type="number" id="sgst" name="sgst" class="form-control"
                                            placeholder="Enter SGST rate" readonly><br>
                                    </div>

                                    <div id="igst-group" class="hidden">
                                        <label for="igst">IGST</label>
                                        <input type="number" id="igst" name="igst" class="form-control"
                                            placeholder="Enter IGST" readonly>
                                    </div>
                                </div>
                            </div>

                            <div id="product-group" class="hidden">
                                <input type="number" id="product_amount" name="product_amount"
                                    class="form-control"><br>
                            </div>

                            <div class="form-group">
                                <label for="after_Tax_Amount">Total Amount Include Tax</label>
                                <input type="text" id="after_Tax_Amount" name="after_Tax_Amount" class="form-control"
                                    readonly>
                            </div>

                            <div class="form-group">
                                <button type="submit" value="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="addProductModal" tabindex="-1" role="dialog"
            aria-labelledby="addProductModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form action="{{ route('addProductInInvoice') }}" method="POST" id="newProductForm">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="new_product_name">Product Name <span class="text-danger">*</span></label>
                                <input type="text" id="new_product_name" name="product_name" class="form-control"
                                    placeholder="Enter product name" required>
                            </div>

                            <div class="form-group">
                                <label for="new_product_description">Product Description</label>
                                <textarea id="new_product_description" name="product_description" class="form-control"
                                    placeholder="Enter product description"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="new_hsn_code">HSN Code</label>
                                <input type="text" id="new_hsn_code" name="hsn_code" class="form-control"
                                    placeholder="Enter HSN code">
                            </div>

                            <div class="form-group">
                                <label for="new_product_amount">Product Amount (₹) <span
                                        class="text-danger">*</span></label>
                                <input type="number" id="new_product_amount" name="product_amount" class="form-control"
                                    placeholder="Enter amount" step="any" required>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Save Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <footer class="footer">
            <div class="social-icons">
                <a href="https://www.facebook.com/cxrana" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                <a href="https://twitter.com/cxrana" class="social-icon"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                <a href="https://www.linkedin.com/in/ahrana/" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
            </div>
            <p class="footer-text">Designed by <i class="fas fa-heart"></i> SNM Techcraft Innovation</p>
        </footer>

        {{-- CORRECT SCRIPT LOADING ORDER --}}
        <!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
        <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>-->
        <!--<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>-->
        <!--<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>-->
        <!--<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>-->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script> 
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <style>
            .suggestions {
                max-height: 250px;
                overflow-y: auto;
                border: 1px solid #ddd;
                border-top: none;
            }

            .suggestions .list-group-item {
                cursor: pointer;
                font-size: 14px;
                padding: 6px 10px;
            }
            
            .auto-filled {
                background-color: #f8f9fa;
            }
        </style>

        <script>
            // ✅ LOAD PRODUCTS FROM CONTROLLER
            let products = @json($product_data);
            let productCounter = 2; // Start from 2 (first row exists)

            $(document).ready(function () {
                // =========================
                // 1. PRODUCT SEARCH & SELECTION (EXISTING - UNCHANGED)
                // =========================
                $(document).on('keyup', '.product-search', function () {
                    const query = $(this).val().toLowerCase().trim();
                    const $suggestions = $(this).closest('td').find('.suggestions');

                    $suggestions.empty().show();

                    if (query.length < 1) {
                        $suggestions.hide();
                        return;
                    }

                    let filtered = products.filter(p =>
                        p.product_name.toLowerCase().includes(query)
                    );

                    if (filtered.length === 0) {
                        $suggestions.append(
                            `<div class="list-group-item text-muted">No results found</div>`
                        );
                        return;
                    }

                    filtered.slice(0, 10).forEach(p => {
                        const safeName = $('<div>').text(p.product_name).html();

                        $suggestions.append(`
                            <a href="#"
                               class="list-group-item list-group-item-action product-item"
                               data-id="${p.id}"
                               data-name="${encodeURIComponent(p.product_name)}"
                               data-price="${p.product_amount}">
                                ${safeName} - ₹${p.product_amount}
                            </a>
                        `);
                    });
                });

                $(document).on('click', '.product-item', function (e) {
                    e.preventDefault();
                    const row = $(this).closest('tr');
                    const productName = decodeURIComponent($(this).data('name'));
                    const price = $(this).data('price');
                    const id = $(this).data('id');

                    row.find('.product-search').val(productName);
                    row.find('.product-id').val(id);
                    row.find('.product-price').val(price);
                    
                    // If custom rate is not checked, set price
                    if(!row.find('.custom-rate-checkbox').is(':checked')){
                        row.find('.price-input').val(price);
                    }
                    
                    row.find('.suggestions').empty().hide();
                    calculateWeightDistribution(); // Recalculate weights
                });

                $(document).on('click', function (e) {
                    if (!$(e.target).closest('.product-search, .suggestions').length) {
                        $('.suggestions').empty().hide();
                    }
                });

                // =========================
                // 2. ADD/REMOVE ROWS (WITH TABLE FUNCTIONALITY)
                // =========================
                $('#add-product-btn').on('click', function () {
                    if (productCounter > 15) {
                        alert('Maximum 15 products allowed.');
                        return;
                    }

                    const row = `
                    <tr>
                        <td data-label="Sr No">${productCounter}</td>
                        <td data-label="Product Name" class="position-relative">
                            <input type="text" name="product_name[]" class="form-control product-search" placeholder="Search Product" autocomplete="off">
                            <div class="suggestions list-group position-absolute w-100" style="z-index: 1000;"></div>
                            <input type="hidden" name="product_id[]" class="product-id">
                            <input type="hidden" class="product-price">
                        </td>
                        <td data-label="Roll">
                            <input type="number" name="roll[]" class="form-control roll-input" min="0" step="any" required>
                        </td>
                        <td data-label="Custom Rate" class="text-center">
                            <input type="checkbox" name="custom_rate[]" class="custom-rate-checkbox">
                        </td>
                        <td data-label="Price">
                            <input type="number" name="price[]" class="form-control price-input" step="any" readonly>
                        </td>
                        <td data-label="Weight">
                            <div class="d-flex align-items-center">
                                <input type="number" name="weight[]" class="form-control weight-input auto-filled" step="any" min="0" readonly>
                                <input type="checkbox" class="custom-weight-checkbox ml-2" title="Check to enter custom weight">
                            </div>
                        </td>
                        <td data-label="Total Amount">
                            <input type="number" name="total_amount[]" class="form-control total-amount-input" step="any" readonly>
                        </td>
                        <td data-label="Action">
                            <button type="button" class="btn btn-danger delete-product-btn btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;

                    $('#product-table tbody').append(row);
                    productCounter++;
                });

                $(document).on('click', '.delete-product-btn', function () {
                    $(this).closest('tr').remove();
                    updateRowNumbers();
                    calculateWeightDistribution(); // Recalculate after deletion
                });

                function updateRowNumbers() {
                    $('#product-table tbody tr').each(function (i) {
                        $(this).find('td:first').text(i + 1);
                        $(this).find('td:first').attr('data-label', 'Sr No');
                    });
                    productCounter = $('#product-table tbody tr').length + 1;
                }

                // =========================
                // 3. CUSTOM RATE HANDLING
                // =========================
                $(document).on('change', '.custom-rate-checkbox', function () {
                    const row = $(this).closest('tr');
                    const priceInput = row.find('.price-input');
                    const originalPrice = row.find('.product-price').val();

                    if ($(this).is(':checked')) {
                        priceInput.prop('readonly', false).focus();
                    } else {
                        priceInput.prop('readonly', true).val(originalPrice);
                    }
                    calculateRowTotal(row);
                });

                // =========================
                // 4. CUSTOM WEIGHT HANDLING
                // =========================
                $(document).on('change', '.custom-weight-checkbox', function () {
                    const row = $(this).closest('tr');
                    const weightInput = row.find('.weight-input');

                    if ($(this).is(':checked')) {
                        weightInput.prop('readonly', false).removeClass('auto-filled').focus();
                    } else {
                        weightInput.prop('readonly', true).addClass('auto-filled');
                        calculateWeightDistribution(); // Recalculate distribution
                    }
                });

                // =========================
                // 5. MAIN CALCULATION ENGINE (TABLE FUNCTIONALITY)
                // =========================
                // Event listeners for calculation triggers
                $('#total_roll, #total_weight').on('input', calculateWeightDistribution);
                
                $(document).on('input', '.roll-input', calculateWeightDistribution);
                
                $(document).on('input', '.weight-input', function() {
                    // Only trigger calculation if custom weight
                    if ($(this).closest('tr').find('.custom-weight-checkbox').is(':checked')) {
                        calculateRowTotal($(this).closest('tr'));
                    }
                });
                
                $(document).on('input', '.price-input', function() {
                    calculateRowTotal($(this).closest('tr'));
                });

                // Main weight distribution function
                function calculateWeightDistribution() {
                    const totalRoll = parseFloat($('#total_roll').val()) || 0;
                    const totalWeight = parseFloat($('#total_weight').val()) || 0;
                    
                    const rows = $('#product-table tbody tr');
                    
                    if (rows.length === 0) return;
                    
                    // Calculate custom weights totals
                    let customWeightTotal = 0;
                    let customRollTotal = 0;
                    
                    rows.each(function() {
                        const row = $(this);
                        const roll = parseFloat(row.find('.roll-input').val()) || 0;
                        
                        if (row.find('.custom-weight-checkbox').is(':checked')) {
                            const weight = parseFloat(row.find('.weight-input').val()) || 0;
                            customWeightTotal += weight;
                            customRollTotal += roll;
                        }
                    });
                    
                    // Calculate remaining for auto distribution
                    const remainingWeight = Math.max(0, totalWeight - customWeightTotal);
                    const remainingRoll = Math.max(0, totalRoll - customRollTotal);
                    
                    // Distribute remaining weight among auto rows
                    rows.each(function() {
                        const row = $(this);
                        const roll = parseFloat(row.find('.roll-input').val()) || 0;
                        
                        // Skip custom weight rows
                        if (row.find('.custom-weight-checkbox').is(':checked')) {
                            calculateRowTotal(row);
                            return;
                        }
                        
                        // Calculate weight for auto rows
                        let weight = 0;
                        if (remainingRoll > 0) {
                            weight = (roll / remainingRoll) * remainingWeight;
                        }
                        
                        // Set weight (no rounding)
                        // row.find('.weight-input').val(weight);
                        row.find('.weight-input').val(weight.toFixed(3));

                        
                        // Calculate row total
                        calculateRowTotal(row);
                    });
                    
                    // Update grand total
                    updateBeforeTaxTotal();
                }

                // Calculate individual row total
                function calculateRowTotal(row) {
                    const price = parseFloat(row.find('.price-input').val()) || 0;
                    const weight = parseFloat(row.find('.weight-input').val()) || 0;
                    const total = price * weight;
                    
                    // Store exact value (no rounding)
                    // row.find('.total-amount-input').val(total);
                    row.find('.total-amount-input').val(total.toFixed(2));

                }

                // Update before tax total
                function updateBeforeTaxTotal() {
                    let total = 0;
                    $('.total-amount-input').each(function() {
                        total += parseFloat($(this).val()) || 0;
                    });
                    
                    // Set exact value
                    $('#before_Tax_Amount').val(total);
                    
                    // Trigger tax calculation if needed
                    if (typeof calculateTotalAmountGST === 'function') {
                        calculateTotalAmountGST();
                    }
                }

                // =========================
                // 6. EXISTING FUNCTIONALITIES (UNCHANGED)
                // =========================
                
                // Auto hide alerts
                if ($('.alert-success').length > 0) {
                    setTimeout(() => $('.alert-success').fadeOut('slow'), 5000);
                }
                if ($('.alert-danger').length > 0) {
                    setTimeout(() => $('.alert-danger').fadeOut('slow'), 5000);
                }

                // Client firm search (existing)
                let $input = $('#firmSearch');
                let $suggestions = $('#suggestions');

                $input.on('input', function() {
                    let query = $(this).val().trim();

                    if (query.length < 2) {
                        $suggestions.empty();
                        return;
                    }

                    $.ajax({
                        url: "{{ route('searchFirmName') }}",
                        method: 'GET',
                        data: { query: query },
                        success: function(data) {
                            $suggestions.empty();

                            if (data.length === 0) {
                                $suggestions.append('<a class="list-group-item list-group-item-action disabled">No results found</a>');
                                return;
                            }

                            data.forEach(client => {
                                $suggestions.append(`
                                    <a href="#" class="list-group-item list-group-item-action"
                                       data-id="${client.id}"
                                       data-name="${client.client_firmName}"
                                       data-city="${client.client_city}"
                                       data-state="${client.client_state}">
                                       
                                       ${client.client_firmName}- ${client.client_city} - ${client.client_state}
                                    </a>
                                `);
                            });
                        },
                        error: function() {
                            $suggestions.empty();
                            $suggestions.append('<a class="list-group-item list-group-item-action disabled text-danger">Error fetching data</a>');
                        }
                    });
                });

                $(document).on('click', '#suggestions a', function(e) {
                    e.preventDefault();
                    let name = $(this).data('name');
                    let id = $(this).data('id');
                    let city = $(this).data('city') || '';
                    let state = $(this).data('state') || '';

                    $('#firmSearch').val(name);
                    $('#client_id').val(id);
                    $('#client_city').val(city);
                    $('#client_state').val(state);
                    $suggestions.empty();
                });

                $(document).click(function(e) {
                    if (!$(e.target).closest('.form-group').length) {
                        $suggestions.empty();
                    }
                });

                // Tax invoice toggle (existing)
                $('#show-tax').change(function() {
                    if ($(this).is(':checked')) {
                        $('#dc_number_container').removeClass('hidden');
                        $('#gst_invoice_no_container').removeClass('hidden');
                        $('#invoice_no_container').addClass('hidden');
                        updateTaxInputs();
                    } else {
                        $('#dc_number_container, #cgst-sgst-group, #igst-group').addClass('hidden');
                        $('#gst_invoice_no_container').addClass('hidden');
                        $('#invoice_no_container').removeClass('hidden');
                        $('#cgst, #sgst, #igst').val('');
                        $('#dc_number').val(''); 
                    }
                    calculateTotalAmountGST();
                });

                // Shipping address toggle (existing)
                $('.address-option-radio').change(function() {
                    if ($('#shipping_new_address').is(':checked')) {
                        $('#shipping-address-container').show();
                    } else {
                        $('#shipping-address-container').hide();
                        $('#shipping_name, #shipping_address, #shipping_gstNo, #shipping_phoneNumber').val('');
                        $('#shipping_city_name, #shipping_city_state').val('');
                    }
                });

                // City-state AJAX (existing)
                $('#shipping_city_name').change(function() {
                    var stateName = $(this).val();

                    $.ajax({
                        url: '/get_city/' + stateName,
                        method: 'GET',
                        success: function(response) {
                            var stateSelect = $('#shipping_city_state');
                            stateSelect.empty();
                            if (response.state) {
                                stateSelect.append('<option value="' + response.state + '">' + response.state + '</option>');
                            } else {
                                stateSelect.append('<option value="">No state found</option>');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(error);
                        }
                    });
                });

                // Compact/Calendar toggle (existing)
                function toggleFields() {
                    const compRadio = $('#comp');
                    const calRadio = $('#cal');
                    const compCalCmContainer = $('#comp_cal_cm_container');
                    const valueLabel = $('#valueLabel');

                    if (compRadio.is(':checked') || calRadio.is(':checked')) {
                        compCalCmContainer.removeClass('hidden');
                        if (compRadio.is(':checked')) {
                            valueLabel.text('Enter Compact Value:');
                        } else if (calRadio.is(':checked')) {
                            valueLabel.text('Enter Calendar Value:');
                        }
                    } else {
                        compCalCmContainer.addClass('hidden');
                    }
                }

                $('#comp, #cal').on('change', toggleFields);

                // Diameter section (existing)
                const addDiameterButton = document.getElementById('add-diameter');
                const additionalDiametersContainer = document.getElementById('additional-diameters');
                const headingPlaceholder = document.getElementById('heading-placeholder');

                const errorMessage = document.createElement('div');
                errorMessage.textContent = "You can only add one additional diameter section.";
                errorMessage.classList.add('alert', 'alert-danger', 'mt-3', 'd-none');
                headingPlaceholder.appendChild(errorMessage);

                addDiameterButton.addEventListener('click', function() {
                    const existingSections = additionalDiametersContainer.querySelectorAll('.diameter-section');

                    if (existingSections.length === 0) {
                        const heading = document.createElement('h4');
                        heading.textContent = "Add Another Diameter Section";
                        headingPlaceholder.appendChild(heading);

                        const newDiameterSection = document.createElement('div');
                        newDiameterSection.classList.add('diameter-section', 'mt-3', 'position-relative');

                        newDiameterSection.innerHTML = `
                            <div class="form-group">
                                <label for="diameter_name2">Diameter Type Name 2</label>
                                <input type="text" name="diameter_name2" class="form-control" placeholder="Enter diameter type name" required>
                            </div>
                            <div class="form-group">
                                <label for="diameter">Diameter 2</label>
                                <input type="text" name="daimeter2" class="form-control" placeholder="Enter diameter" required>
                            </div>
                            <div class="form-group">
                                <label for="quantity">Quantity 2</label>
                                <input type="text" name="quantity2" class="form-control" placeholder="Enter quantity" required>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm position-absolute" style="top: -30px; right: 23px;" id="remove-diameter">
                                <i class="fas fa-times"></i>
                            </button>
                        `;

                        additionalDiametersContainer.appendChild(newDiameterSection);

                        const removeButton = newDiameterSection.querySelector('#remove-diameter');
                        removeButton.addEventListener('click', function() {
                            newDiameterSection.remove();
                            heading.remove();
                            errorMessage.classList.add('d-none');
                        });

                        errorMessage.classList.add('d-none');
                    } else {
                        errorMessage.classList.remove('d-none');
                    }
                });

                // Tax inputs visibility
                function updateTaxInputs() {
                    const clientAddress = $('#client_state').val();
                    console.log('city', clientAddress);

                    if (clientAddress && clientAddress.toLowerCase().includes("gujarat")) {
                        $('#cgst-sgst-group').removeClass('hidden');
                        $('#igst-group').addClass('hidden');
                    } else {
                        $('#cgst-sgst-group').addClass('hidden');
                        $('#igst-group').removeClass('hidden');
                    }
                }

                // Discount and tax triggers
                $('#discount_rate, #show-tax').on('input change', function() {
                    if (typeof calculateTotalAmountGST === 'function') {
                        calculateTotalAmountGST();
                    }
                });
            });
        </script>

        {{-- TAX CALCULATION (EXISTING - UNCHANGED) --}}
        <script>
            function calculateTotalAmountGST() {
                let originalAmount = parseFloat($('#before_Tax_Amount').val()) || 0;
                let discountRate = parseFloat($('#discount_rate').val()) || 0;

                // If first time, save original amount
                if (!originalAmount || originalAmount === 0) {
                    originalAmount = parseFloat($('#before_Tax_Amount').val()) || 0;
                    $('#before_Tax_Amount').attr('data-original', originalAmount);
                }

                // Apply discount
                let discountAmount = (originalAmount * discountRate) / 100;
                let afterDiscount = originalAmount - discountAmount;

                // ALWAYS UPDATE BEFORE TAX FIELD
                $('#before_Tax_Amount').val(afterDiscount.toFixed(3));

                // If tax invoice not selected, stop here
                if (!$('#show-tax').is(':checked')) {
                    $('#after_Tax_Amount').val(afterDiscount.toFixed(3));
                    $('#cgst').val('');
                    $('#sgst').val('');
                    $('#igst').val('');
                    return;
                }

                // Tax calculations on discounted amount
                let cgst = 0, sgst = 0, igst = 0;
                let finalAmount = afterDiscount;

                const state = ($('#client_state').val() || '').toLowerCase();

                if (state.includes('gujarat')) {
                    cgst = afterDiscount * 0.025;
                    sgst = afterDiscount * 0.025;

                    $('#cgst').val(cgst.toFixed(3));
                    $('#sgst').val(sgst.toFixed(3));
                    $('#igst').val('');

                    finalAmount += cgst + sgst;
                } else {
                    igst = afterDiscount * 0.05;

                    $('#igst').val(igst.toFixed(3));
                    $('#cgst').val('');
                    $('#sgst').val('');

                    finalAmount += igst;
                }

                $('#after_Tax_Amount').val(finalAmount.toFixed(3));
            }
        </script>
<script>

$('#addProductModal').on('hidden.bs.modal', function () {
    $(this).find('form')[0].reset(); // Modal ka form reset hoga
});


$('#newProductForm').on('submit', function(e){
    e.preventDefault(); 

    let formData = $(this).serialize();
    const $form = $(this);
    const $modal = $('#addProductModal');
    
    // सबमिट बटन को डिसेबल करें
    $form.find('button[type="submit"]').prop('disabled', true); 

    $.ajax({
        url: "{{ route('addProductInInvoice') }}",
        type: "POST",
        data: formData,
        success: function(response){
            $form.find('button[type="submit"]').prop('disabled', false); // री-इनेबल

            if(response.success){
    // 1. Add new product to the local array
    // Check karein ki products define hai aur response.product aa raha hai
    if (typeof products !== 'undefined' && response.product) {
        products.unshift(response.product);
    }
    
    // 2. Show success message
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: response.message,
        timer: 1500,
        showConfirmButton: false
    }).then(() => {
        // --- MODAL CLOSE FIX START ---
        
        // 1. Standard Bootstrap method try karein
        $('#addProductModal').modal('hide'); 

        // 2. Agar upar wala fail ho jaye, to zabardasti (Forcefully) close karein
        // Ye manual tarika backdrop (kaala background) bhi hata dega
        setTimeout(function() {
            $('#addProductModal').removeClass('show');
            $('#addProductModal').css('display', 'none');
            $('#addProductModal').attr('aria-hidden', 'true');
            
            // Backdrop (Black Overlay) remove karein
            $('.modal-backdrop').remove(); 
            
            // Body se modal-open class hatayein taki scroll wapis aa jaye
            $('body').removeClass('modal-open');
            $('body').css('padding-right', '');
        }, 100); // Thoda delay taaki animation clash na kare
        
        // --- MODAL CLOSE FIX END ---
    });

} else {
                // Handle non-success response from server (e.g., validation errors)
                Swal.fire({
                    icon: 'warning',
                    title: 'Alert',
                    text: response.message || 'Product could not be added (Server response was not successful).'
                });
            }
        },
        error: function(xhr){
            $form.find('button[type="submit"]').prop('disabled', false); // री-इनेबल
            console.error("AJAX Error Response:", xhr.responseText); 
            
            let errorMessage = 'Something went wrong (Server Error). Please check console for details.';
            
            if (xhr.responseJSON && xhr.responseJSON.message) {
                 errorMessage = xhr.responseJSON.message;
            } else if (xhr.status === 419) {
                // CSRF Token Mismatch
                errorMessage = "Security Token Expired. Please reload the page and try again.";
            } else if (xhr.status === 422) {
                // Validation Error
                errorMessage = "Validation failed. Please check your inputs.";
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    // Display the first validation error to the user
                    errorMessage += "\nError: " + Object.values(errors)[0][0];
                }
            }

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: errorMessage
            });
        }
    });
});
$('form').on('submit', function (e) {

    let totalRollEntered = parseFloat($('#total_roll').val()) || 0;
    let totalWeightEntered = parseFloat($('#total_weight').val()) || 0;

    let tableRollTotal = 0;
    let tableWeightTotal = 0;

    // Calculate table totals
    $('.roll-input').each(function () {
        tableRollTotal += parseFloat($(this).val()) || 0;
    });

    $('.weight-input').each(function () {
        tableWeightTotal += parseFloat($(this).val()) || 0;
    });

    // Round numbers for safe comparison
    tableRollTotal = parseFloat(tableRollTotal.toFixed(3));
    tableWeightTotal = parseFloat(tableWeightTotal.toFixed(3));

    // VALIDATION
    if (totalRollEntered !== tableRollTotal || totalWeightEntered !== tableWeightTotal) {
        e.preventDefault(); // STOP FORM SUBMISSION

        Swal.fire({
            icon: "error",
            title: "Total Mismatch!",
            html: `
                <b>Total Roll / Weight do NOT match!</b><br><br>
                <table style="width:100%;text-align:left">
                    <tr><td><b>Entered Total Roll:</b></td><td>${totalRollEntered}</td></tr>
                    <tr><td><b>Table Roll Total:</b></td><td>${tableRollTotal}</td></tr>
                    <tr><td><b>Entered Total Weight:</b></td><td>${totalWeightEntered}</td></tr>
                    <tr><td><b>Table Weight Total:</b></td><td>${tableWeightTotal}</td></tr>
                </table>
                <br>
                Please Check The Total Weight and Total Roll
            `,
        });

        return false;
    }

    // If everything OK → Allow submit
    return true;
});

</script>


    </body>
</html>