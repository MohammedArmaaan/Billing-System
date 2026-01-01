<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('public/images/logo-black.png') }}" type="image/png" />
    <title>{{ isset($invoice) ? 'Edit Invoice' : 'Add Invoice' }}</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
        }

        .hidden {
            display: none;
        }

        .container {
            max-width: 95%;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .form-group label {
            font-weight: bold;
            color: #555;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            margin-bottom: 10px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table th {
            background-color: #f8f9fa;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .suggestions {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-top: none;
            position: absolute;
            width: 100%;
            z-index: 1000;
            background: white;
            display: none;
        }

        .suggestions .list-group-item {
            cursor: pointer;
            padding: 8px 10px;
        }

        .suggestions .list-group-item:hover {
            background-color: #f0f0f0;
        }

        .auto-filled {
            background-color: #f8f9fa;
            color: #6c757d;
        }

        @media screen and (max-width: 768px) {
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
                background: #fff;
                padding: 10px;
            }

            .table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                border: none;
                border-bottom: 1px solid #eee;
            }

            .table td:before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                top: 49%;
                transform: translateY(-197%);
                font-weight: bold;
                text-align: left;
            }

            .table td:last-child {
                text-align: center;
                padding-left: 0;
            }

            .table td:last-child:before {
                display: none;
            }
        }

        .diameter-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
            margin-bottom: 15px;
        }

        input.tax_invoice {
            width: 20px;
            height: 20px;
        }

        .radio-container label {
            margin-right: 20px;
            cursor: pointer;
        }

        .position-relative {
            position: relative;
        }
    </style>
</head>

<body>

    @extends('Admin.layouts.main')

    @section('main-container')
        <div class="page-wrapper">
            <div class="page-content">
                <div class="container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1>{{ isset($invoice) ? 'Edit Invoice' : 'Add Invoice' }}</h1>
                        <a href="{{ route('invoiceList') }}" class="btn btn-secondary">Back to List</a>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <form action="{{ isset($invoice) ? route('updateInvoice', $invoice->id) : route('saveInvoice') }}" method="POST" id="invoiceForm">
                                @csrf
                                @if (isset($invoice))
                                    @method('PUT')
                                @endif

                                @if (session()->has('success'))
                                    <div class="alert alert-success">{{ session()->get('success') }}</div>
                                @endif
                                @if (session('error'))
                                    <div class="alert alert-danger">{{ session()->get('error') }}</div>
                                @endif

                                <div class="form-group position-relative">
                                    <label for="firmSearch">Client Firm Name <span class="text-danger">*</span></label>
                                    <input type="text" id="firmSearch" class="form-control" placeholder="Search Client Firm Name" value="{{ old('client_firmName', $invoice->client->client_firmName ?? '') }}" autocomplete="off" required>
                                    <div id="client-suggestions" class="suggestions list-group"></div>
                                    <input type="hidden" id="client_id" name="client_id" value="{{ old('client_id', $invoice->client_id ?? '') }}">
                                    <input type="hidden" id="client_city" name="client_city" value="{{ old('client_city', $invoice->client->client_city ?? '') }}">
                                    <input type="hidden" id="client_state" name="client_state" value="{{ old('client_state', $invoice->client->client_state ?? '') }}">
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="knitting">Knitting <span class="text-danger">*</span></label>
                                            <input type="text" id="knitting" name="knitting" class="form-control" value="{{ old('knitting', $invoice->knitting ?? '') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="marking">Marking <span class="text-danger">*</span></label>
                                            <input type="text" id="marking" name="marking" class="form-control" value="{{ old('marking', $invoice->marking ?? '') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="invoice_date">Invoice Date <span class="text-danger">*</span></label>
                                            <input type="date" id="invoice_date" name="invoice_date" class="form-control" value="{{ old('invoice_date', isset($invoice) ? date('Y-m-d', strtotime($invoice->invoice_date)) : date('Y-m-d')) }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group shadow p-3 mb-4 bg-white rounded">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <h4>Diameter Section</h4>
                                        <button type="button" id="add-diameter" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add More
                                        </button>
                                    </div>

                                    <div id="diameter-container" class="mt-3">
                                        <div class="diameter-section">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label>Diameter Type Name 1</label>
                                                    <input type="text" name="diameter_name1" class="form-control" value="{{ old('diameter_name1', $invoice->diameter_name1 ?? '') }}">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Diameter 1</label>
                                                    <input type="text" name="daimeter1" class="form-control" value="{{ old('daimeter1', $invoice->daimeter1 ?? '') }}">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Quantity 1</label>
                                                    <input type="text" name="quantity1" class="form-control" value="{{ old('quantity1', $invoice->quantity1 ?? '') }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div id="additional-diameters">
                                            @if (isset($invoice) && $invoice->diameter_name2)
                                                <div class="diameter-section position-relative mt-3">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label>Diameter Type Name 2</label>
                                                            <input type="text" name="diameter_name2" class="form-control" value="{{ old('diameter_name2', $invoice->diameter_name2 ?? '') }}">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label>Diameter 2</label>
                                                            <input type="text" name="daimeter2" class="form-control" value="{{ old('daimeter2', $invoice->daimeter2 ?? '') }}">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label>Quantity 2</label>
                                                            <input type="text" name="quantity2" class="form-control" value="{{ old('quantity2', $invoice->quantity2 ?? '') }}">
                                                        </div>
                                                    </div>
                                                    <button type="button" class="btn btn-danger btn-sm position-absolute remove-diameter" style="top: -10px; right: -10px;"><i class="fas fa-times"></i></button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="card bg-light mb-3">
                                    <div class="card-body">
                                        <h5>Process Type:</h5>
                                        <div class="radio-container">
                                            <label>
                                                <input type="radio" id="comp" name="options" value="comp" {{ old('options', $invoice->options ?? '') == 'comp' ? 'checked' : '' }}> Compact
                                            </label>
                                            <label>
                                                <input type="radio" id="cal" name="options" value="cal" {{ old('options', $invoice->options ?? '') == 'cal' ? 'checked' : '' }}> Calendar
                                            </label>
                                        </div>
                                        <div id="comp_cal_cm_container" class="hidden mt-2">
                                            <label id="valueLabel" for="comp_cal_cm">Value:</label>
                                            <input type="text" id="comp_cal_cm" name="comp_cal_cm" class="form-control" style="width: 200px;" value="{{ old('comp_cal_cm', $invoice->comp_cal_cm ?? '') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="quality">Quality <span class="text-danger">*</span></label>
                                    <input type="text" id="quality" name="quality" class="form-control" value="{{ old('quality', $invoice->quality ?? '') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="notes">Notes</label>
                                    <textarea id="notes" name="notes" class="form-control" rows="3">{{ old('notes', $invoice->notes ?? '') }}</textarea>
                                </div>

                                <div class="form-group mt-4 p-3 border rounded">
                                    <h5>Shipping Details</h5>
                                    <div class="form-group add">
                                        <div class="mr-4">
                                            <input type="radio" id="default_address" name="address_type" value="false" {{ old('address_type', $invoice->address_type ?? 'false') == 'false' ? 'checked' : '' }}>
                                            <label for="default_address" class="d-inline">Default Address</label>
                                        </div>
                                        <div>
                                            <input type="radio" id="shipping_new_address" name="address_type" value="true" {{ old('address_type', $invoice->address_type ?? 'false') == 'true' ? 'checked' : '' }}>
                                            <label for="shipping_new_address" class="d-inline">New Shipping Address</label>
                                        </div>
                                    </div>

                                    <div id="shipping-address-container" class="hidden bg-light p-3 mt-2">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label>Buyer Name</label>
                                                <input type="text" name="shipping_name" class="form-control" value="{{ old('shipping_name', $invoice->shipping_name ?? '') }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label>GST Number</label>
                                                <input type="text" name="shipping_gstNo" class="form-control" value="{{ old('shipping_gstNo', $invoice->shipping_gstNo ?? '') }}">
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <label>Address</label>
                                                <textarea name="shipping_address" class="form-control">{{ old('shipping_address', $invoice->shipping_address ?? '') }}</textarea>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <label>City</label>
                                                <select id="shipping_city_name" name="shipping_city_name" class="form-control">
                                                    <option value="">Select City</option>
                                                    @foreach ($cities as $city_name)
                                                        <option value="{{ $city_name }}" {{ old('shipping_city_name', $invoice->shipping_city_name ?? '') == $city_name ? 'selected' : '' }}>{{ $city_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <label>State</label>
                                                <select id="shipping_city_state" name="shipping_city_state" class="form-control">
                                                    <option value="">Select State</option>
                                                    @if (isset($invoice) && $invoice->shipping_city_state)
                                                        <option value="{{ $invoice->shipping_city_state }}" selected>{{ $invoice->shipping_city_state }}</option>
                                                    @endif
                                                    @foreach ($states as $state)
                                                        <option value="{{ $state }}">{{ $state }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <label>Phone</label>
                                                <input type="tel" name="shipping_phoneNumber" class="form-control" value="{{ old('shipping_phoneNumber', $invoice->shipping_phoneNumber ?? '') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <div class="form-group p-3 rounded" style="background-color: #e9ecef;">
                                            <label>Total Roll (Target) <span class="text-danger">*</span></label>
                                            <input type="number" id="total_roll" name="total_roll" class="form-control" value="{{ old('total_roll', $invoice->total_roll ?? '') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group p-3 rounded" style="background-color: #e9ecef;">
                                            <label>Total Weight (Target) <span class="text-danger">*</span></label>
                                            <input type="number" id="total_weight" name="total_weight" class="form-control" value="{{ old('total_weight', $invoice->total_weight ?? '') }}" required min="0" step="any">
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive mt-3">
                                    <table id="product-table" class="table table-bordered table-hover">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th width="5%">Sr</th>
                                                <th width="25%">Product</th>
                                                <th width="10%">Roll</th>
                                                <th width="5%">Cust. Rate</th>
                                                <th width="15%">Price</th>
                                                <th width="15%">Weight</th>
                                                <th width="15%">Total</th>
                                                <th width="10%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $products = isset($invoice) ? $invoice->products : [];
                                                if (count($products) == 0) {
                                                    $products = [null];
                                                }
                                            @endphp

                                            @foreach ($products as $index => $prod)
                                                <tr>
                                                    <td data-label="Sr No">{{ $index + 1 }}</td>
                                                    <td data-label="Product Name">
                                                        <div class="position-relative">
                                                            <input type="text" name="product_name[]" class="form-control product-search" placeholder="Search Product" autocomplete="off" value="{{ $prod ? $prod->product_name : '' }}">
                                                            <div class="suggestions list-group"></div>
                                                            <input type="hidden" name="product_id[]" class="product-id" value="{{ $prod ? $prod->product_id : '' }}">
                                                            <input type="hidden" class="original-price" value="{{ $prod ? $prod->price : '' }}">
                                                        </div>
                                                    </td>
                                                    <td data-label="Roll">
                                                        <input type="number" name="roll[]" class="form-control roll-input" required value="{{ $prod ? $prod->roll : '' }}">
                                                    </td>
                                                    <td data-label="Custom Rate" style="top:84% !importants">
                                                        <div class="d-flex justify-content-center align-items-center" >
                                                            <input type="checkbox" name="custom_rate[]" class="custom-rate-checkbox" {{ $prod && $prod->custom_rate ? 'checked' : '' }}>
                                                        </div>
                                                    </td>
                                                    <td data-label="Price">
                                                        <input type="number" name="price[]" class="form-control price-input" step="any" value="{{ $prod ? $prod->price : '' }}" {{ $prod && $prod->custom_rate ? '' : 'readonly' }}>
                                                    </td>
                                                    <td data-label="Weight">
                                                        <div class="d-flex align-items-center">
                                                            <input type="number" name="weight[]" class="form-control weight-input {{ $prod && $prod->custom_weight ? '' : 'auto-filled' }}" required min="0" step="any" value="{{ $prod ? $prod->weight : '' }}" {{ $prod && $prod->custom_weight ? '' : 'readonly' }}>
                                                            <div class="ml-2">
                                                                <input type="checkbox" class="custom-weight-checkbox" title="Manual Weight" {{ $prod && $prod->custom_weight ? 'checked' : '' }}>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td data-label="Total Amount">
                                                        <input type="number" name="total_amount[]" class="form-control total-amount-input" readonly value="{{ $prod ? $prod->total_amount : '' }}">
                                                    </td>
                                                    <td data-label="Action">
                                                        @if ($index > 0)
                                                            <button type="button" class="btn btn-danger btn-sm delete-product-btn"><i class="fas fa-trash"></i></button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="form-group d-flex align-items-center gap-3 mt-3">
                                    <button type="button" id="add-product-btn" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Add Product Row
                                    </button>
                                    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addProductModal">
                                        <i class="fas fa-box"></i> Create New Product
                                    </button>
                                </div>

                                <hr>
                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Discount Rate (%)</label>
                                            <input type="number" id="discount_rate" name="discount_rate" class="form-control" value="{{ old('discount_rate', $invoice->discount_rate ?? '0') }}" step="any">
                                        </div>

                                        <div class="form-group">
                                            <label>Amount (Before Tax)</label>
                                            <input type="text" id="before_Tax_Amount" name="before_Tax_Amount" class="form-control" readonly value="{{ old('before_Tax_Amount', $invoice->before_Tax_Amount ?? '') }}">
                                        </div>

                                        <div class="form-group d-flex align-items-center">
                                            <input type="checkbox" name="tax_invoice" id="show-tax" class="tax_invoice mr-2" {{ old('tax_invoice', $invoice->tax_invoice ?? false) ? 'checked' : '' }}>
                                            <label for="show-tax" class="mb-0">Apply Tax (GST)</label>
                                        </div>

                                        <div id="tax-section" class="hidden p-3 bg-light border rounded">
                                            <div class="form-group" id="dc_number_container">
                                                <label>DC Number</label>
                                                <input type="number" id="dc_number" name="dc_number" class="form-control" value="{{ old('dc_number', $dcNumber) }}">
                                            </div>

                                            <div id="cgst-sgst-group" class="hidden">
                                                <label>CGST (2.5%)</label>
                                                <input type="number" id="cgst" name="cgst" class="form-control" readonly value="{{ old('cgst', $invoice->cgst ?? '') }}">
                                                <label class="mt-2">SGST (2.5%)</label>
                                                <input type="number" id="sgst" name="sgst" class="form-control" readonly value="{{ old('sgst', $invoice->sgst ?? '') }}">
                                            </div>

                                            <div id="igst-group" class="hidden">
                                                <label>IGST (5%)</label>
                                                <input type="number" id="igst" name="igst" class="form-control" readonly value="{{ old('igst', $invoice->igst ?? '') }}">
                                            </div>
                                        </div>

                                        <div class="form-group mt-3">
                                            <label><strong>Final Amount (Inc. Tax)</strong></label>
                                            <input type="text" id="after_Tax_Amount" name="after_Tax_Amount" class="form-control font-weight-bold" readonly value="{{ old('after_Tax_Amount', $invoice->after_Tax_Amount ?? '') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group text-center mt-5">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">{{ isset($invoice) ? 'Update Invoice' : 'Save Invoice' }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addProductModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Create New Product</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form id="newProductForm">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Product Name *</label>
                                <input type="text" name="product_name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="product_description" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <label>HSN Code</label>
                                <input type="text" name="hsn_code" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Price (₹) *</label>
                                <input type="number" name="product_amount" class="form-control" step="any" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <footer class="footer" style="bottom: 0; width: 100%; text-align: center; padding: 10px 0; background-color: #f8f9fa;">
            <p class="footer-text">Designed by <i class="fas fa-heart"></i> SNM Techcraft Innovation</p>
        </footer>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

        <script>
    // GLOBAL VARIABLES
    let products = @json($product_data);
    let productCounter = $('#product-table tbody tr').length + 1;

    $(document).ready(function() {
        // Initialize on page load
        initializePage();
        
        // --- 1. INITIALIZATION ---
        function initializePage() {
            // Set initial states
            checkTaxVisibility();
            checkAddressVisibility();
            toggleProcessOptions();
            
            // Initialize product calculations (use new engine)
            // calculateWeightDistribution();
            
            // Recalculate all row totals (in case values already stored)
            $('#product-table tbody tr').each(function() {
                calculateRowTotal($(this));
            });
            
            // Calculate final totals (discount + GST)
            calculateFinalTotals();
        }

        // --- 2. CLIENT SEARCH ---
        $('#firmSearch').on('input', function() {
            let query = $(this).val().trim();
            let $suggestions = $('#client-suggestions');
            
            if (query.length < 2) {
                $suggestions.hide().empty();
                return;
            }

            $.ajax({
                url: "{{ route('searchFirmName') }}",
                method: 'GET',
                data: { query: query },
                success: function(data) {
                    $suggestions.empty();
                    
                    if (data.length === 0) {
                        $suggestions.append('<a class="list-group-item disabled">No results found</a>');
                    } else {
                        data.forEach(client => {
                            $suggestions.append(`
                                <a href="#" class="list-group-item list-group-item-action client-item"
                                   data-id="${client.id}"
                                   data-name="${client.client_firmName}"
                                   data-city="${client.client_city}"
                                   data-state="${client.client_state}">
                                   ${client.client_firmName} - ${client.client_city}
                                </a>
                            `);
                        });
                    }
                    $suggestions.show();
                }
            });
        });

        // Client selection
        $(document).on('click', '.client-item', function(e) {
            e.preventDefault();
            $('#firmSearch').val($(this).data('name'));
            $('#client_id').val($(this).data('id'));
            $('#client_city').val($(this).data('city'));
            $('#client_state').val($(this).data('state'));
            $('#client-suggestions').hide().empty();
            
            checkTaxVisibility();
            calculateFinalTotals();
        });

        // Hide suggestions on outside click
        $(document).click(function(e) {
            if (!$(e.target).closest('.position-relative').length) {
                $('.suggestions').hide().empty();
            }
        });

        // --- 3. PRODUCT SEARCH ---
        $(document).on('keyup', '.product-search', function() {
            const query = $(this).val().toLowerCase().trim();
            const $suggestions = $(this).siblings('.suggestions');
            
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

        // Product selection
        $(document).on('click', '.product-item', function(e) {
            e.preventDefault();
            const row = $(this).closest('tr');
            const productName = decodeURIComponent($(this).data('name'));
            const price = $(this).data('price');
            const id = $(this).data('id');

            row.find('.product-search').val(productName);
            row.find('.product-id').val(id);
            row.find('.original-price').val(price);
            
            // If custom rate is not checked, set price
            if(!row.find('.custom-rate-checkbox').is(':checked')){
                row.find('.price-input').val(price);
            }
            
            row.find('.suggestions').empty().hide();
            // calculateWeightDistribution();
        });

        // --- 4. ADD/REMOVE ROWS ---
        $('#add-product-btn').on('click', function() {
            if (productCounter > 15) {
                alert('Maximum 15 products allowed.');
                return;
            }

            const row = `
            <tr>
                <td data-label="Sr No">${productCounter}</td>
                <td data-label="Product Name" class="position-relative">
                    <input type="text" name="product_name[]" class="form-control product-search" placeholder="Search Product" autocomplete="off">
                    <div class="suggestions list-group"></div>
                    <input type="hidden" name="product_id[]" class="product-id">
                    <input type="hidden" class="original-price">
                </td>
                <td data-label="Roll">
                    <input type="number" name="roll[]" class="form-control roll-input" required>
                </td>
                <td data-label="Custom Rate" class="text-center">
                    <input type="checkbox" name="custom_rate[]" class="custom-rate-checkbox">
                </td>
                <td data-label="Price">
                    <input type="number" name="price[]" class="form-control price-input" step="any" readonly>
                </td>
                <td data-label="Weight">
                    <div class="d-flex align-items-center">
                        <input type="number" name="weight[]" class="form-control weight-input auto-filled" required min="0" step="any" readonly>
                        <div class="ml-2">
                            <input type="checkbox" class="custom-weight-checkbox" title="Manual Weight">
                        </div>
                    </div>
                </td>
                <td data-label="Total Amount">
                    <input type="number" name="total_amount[]" class="form-control total-amount-input" readonly>
                </td>
                <td data-label="Action">
                    <button type="button" class="btn btn-danger btn-sm delete-product-btn">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>`;

            $('#product-table tbody').append(row);
            productCounter++;
            renumberRows();
            calculateWeightDistribution();
        });

        // Delete row
        $(document).on('click', '.delete-product-btn', function() {
            $(this).closest('tr').remove();
            renumberRows();
            calculateWeightDistribution();
        });
        // =========================================
        // ✅ FORCE 3-DECIMAL FORMAT FOR ALL WEIGHTS
        // =========================================
        function formatAllWeightsTo3Decimal() {
            $('.weight-input').each(function () {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    $(this).val(val.toFixed(3));
                }
            });
        }
        
        // ✅ PAGE LOAD PAR DB WEIGHTS KO FORMAT KARO
        $(document).ready(function () {
            formatAllWeightsTo3Decimal();
        });
        
        // ✅ USER MANUAL INPUT PAR BHI 3 DECIMAL FIX
        $(document).on('blur', '.weight-input', function () {
            let val = parseFloat($(this).val());
            if (!isNaN(val)) {
                $(this).val(val.toFixed(3));
            }
        
            // Row + total update
            const row = $(this).closest('tr');
            calculateRowTotal(row);
            updateBeforeTaxTotal();
        });

        function renumberRows() {
            $('#product-table tbody tr').each(function(i) {
                $(this).find('td:first').text(i + 1);
                $(this).find('td:first').attr('data-label', 'Sr No');
            });
            productCounter = $('#product-table tbody tr').length + 1;
        }

        // --- 5. CHECKBOX LOGIC ---
        // Custom Rate toggle
        $(document).on('change', '.custom-rate-checkbox', function() {
            const row = $(this).closest('tr');
            const priceInput = row.find('.price-input');
            const originalPrice = row.find('.original-price').val();

            if ($(this).is(':checked')) {
                priceInput.prop('readonly', false).focus();
            } else {
                priceInput.prop('readonly', true).val(originalPrice);
            }
            calculateRowTotal(row);
            updateBeforeTaxTotal();
        });

        // Custom Weight toggle
        $(document).on('change', '.custom-weight-checkbox', function() {
            const row = $(this).closest('tr');
            const weightInput = row.find('.weight-input');

            if ($(this).is(':checked')) {
                weightInput.prop('readonly', false).removeClass('auto-filled').focus();
            } else {
                weightInput.prop('readonly', true).addClass('auto-filled');
                // calculateWeightDistribution();
            }
        });

        // --- 6. CORE CALCULATION ENGINE (ADD-FILE STYLE) ---
        // Wrapper (backward compatible calls)
        function updateWeightFields() {
            calculateWeightDistribution();
        }

        // Event listeners
        $('#total_roll, #total_weight').on('input', calculateWeightDistribution);
        $(document).on('input', '.roll-input', calculateWeightDistribution);

        $(document).on('input', '.weight-input', function() {
            if ($(this).closest('tr').find('.custom-weight-checkbox').is(':checked')) {
                calculateRowTotal($(this).closest('tr'));
                updateBeforeTaxTotal();
            }
        });
        
        $(document).on('input', '.price-input', function() {
            calculateRowTotal($(this).closest('tr'));
            updateBeforeTaxTotal();
        });

        // Main weight distribution function (same logic as Add file)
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
                
                // Set weight with 3 decimal places
                row.find('.weight-input').val(weight.toFixed(3));
                
                // Calculate row total
                calculateRowTotal(row);
            });
            
            // Update grand total
            updateBeforeTaxTotal();
        }

        // Calculate individual row total
        function calculateRowTotal(row) {
            const price = parseFloat($(row).find('.price-input').val()) || 0;
            const weight = parseFloat($(row).find('.weight-input').val()) || 0;
            const total = price * weight;
            
            $(row).find('.total-amount-input').val(total.toFixed(2));
        }

        // Update before tax total
        function updateBeforeTaxTotal() {
            let total = 0;
            $('.total-amount-input').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            
            $('#before_Tax_Amount').val(total.toFixed(3));
            calculateFinalTotals();
        }

        // --- 7. TAX & DISCOUNT LOGIC ---
        $('#discount_rate, #show-tax').on('input change', calculateFinalTotals);

        function calculateFinalTotals() {
            let originalAmount = parseFloat($('#before_Tax_Amount').val()) || 0;
            let discountRate = parseFloat($('#discount_rate').val()) || 0;

            // Apply discount
            let discountAmount = (originalAmount * discountRate) / 100;
            let afterDiscount = originalAmount - discountAmount;

            $('#before_Tax_Amount').val(afterDiscount.toFixed(3));

            // If tax invoice not selected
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

        function checkTaxVisibility() {
            if ($('#show-tax').is(':checked')) {
                $('#tax-section').removeClass('hidden');
                $('#dc_number_container').removeClass('hidden');
                
                const state = ($('#client_state').val() || '').toLowerCase();
                if (state.includes('gujarat')) {
                    $('#cgst-sgst-group').removeClass('hidden');
                    $('#igst-group').addClass('hidden');
                } else {
                    $('#cgst-sgst-group').addClass('hidden');
                    $('#igst-group').removeClass('hidden');
                }
            } else {
                $('#tax-section').addClass('hidden');
                $('#dc_number_container').addClass('hidden');
            }
        }

        // --- 8. UI HELPERS ---
        // Process options
        $('input[name="options"]').change(toggleProcessOptions);

        function toggleProcessOptions() {
            if ($('#comp').is(':checked')) {
                $('#comp_cal_cm_container').removeClass('hidden');
                $('#valueLabel').text('Enter Compact Value:');
            } else if ($('#cal').is(':checked')) {
                $('#comp_cal_cm_container').removeClass('hidden');
                $('#valueLabel').text('Enter Calendar Value:');
            } else {
                $('#comp_cal_cm_container').addClass('hidden');
            }
        }

        // Address toggle
        $('input[name="address_type"]').change(checkAddressVisibility);

        function checkAddressVisibility() {
            if ($('#shipping_new_address').is(':checked')) {
                $('#shipping-address-container').removeClass('hidden');
            } else {
                $('#shipping-address-container').addClass('hidden');
            }
        }

        // City-state AJAX
        $('#shipping_city_name').change(function() {
            let city = $(this).val();
            if (!city) return;
            
            $.get('/get_city/' + encodeURIComponent(city), function(data) {
                let $state = $('#shipping_city_state');
                $state.empty();
                if (data.state) {
                    $state.append(`<option value="${data.state}" selected>${data.state}</option>`);
                }
            }).fail(function() {
                console.log('Failed to fetch state for city:', city);
            });
        });

        // Diameter section
        $('#add-diameter').click(function() {
            if ($('#additional-diameters').children().length === 0) {
                let html = `
                    <div class="diameter-section position-relative mt-3">
                        <div class="row">
                            <div class="col-md-4">
                                <label>Diameter Type Name 2</label>
                                <input type="text" name="diameter_name2" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label>Diameter 2</label>
                                <input type="text" name="daimeter2" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label>Quantity 2</label>
                                <input type="text" name="quantity2" class="form-control">
                            </div>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm position-absolute remove-diameter" style="top: -10px; right: -10px;">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>`;
                $('#additional-diameters').append(html);
            } else {
                Swal.fire('Limit Reached', 'You can only add one additional diameter section.', 'warning');
            }
        });

        $(document).on('click', '.remove-diameter', function() {
            $(this).closest('.diameter-section').remove();
        });

        // --- 9. ADD NEW PRODUCT MODAL ---
        $('#newProductForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('addProductInInvoice') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
    if (response.success) {
        // 1. Add to global products array
        products.push({
            id: response.product.id,
            product_name: response.product.product_name,
            product_amount: response.product.product_amount
        });

        // 2. Auto-fill into the last empty row
        let $lastRow = $('#product-table tbody tr:last');
        let nameVal = $lastRow.find('.product-search').val();

        if (nameVal === '') {
            $lastRow.find('.product-search').val(response.product.product_name);
            $lastRow.find('.product-id').val(response.product.id);
            $lastRow.find('.original-price').val(response.product.product_amount);
            $lastRow.find('.price-input').val(response.product.product_amount);
            calculateWeightDistribution();
        }
        
        // Reset Form
        $('#newProductForm')[0].reset();

        // 3. SUCCESS ALERT & FORCE CLOSE MODAL
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: 'Product Added Successfully',
            timer: 1500,
            showConfirmButton: false
        }).then(() => {
            // --- FORCE CLOSE LOGIC START ---
            // Standard close try karein
            $('#addProductModal').modal('hide');
            
            // Agar standard close fail ho, to manual CSS/Classes remove karein
            $('#addProductModal').removeClass('show');
            $('#addProductModal').css('display', 'none');
            $('#addProductModal').attr('aria-hidden', 'true');
            
            // Backdrop (Black Overlay) remove karein
            $('.modal-backdrop').remove();
            
            // Body scroll wapis layein
            $('body').removeClass('modal-open');
            $('body').css('padding-right', '');
            // --- FORCE CLOSE LOGIC END ---
        });
    }
},
                error: function(xhr) {
                    Swal.fire('Error', 'Failed to save product', 'error');
                }
            });
        });

        // --- 10. FORM VALIDATION ---
        $('#invoiceForm').on('submit', function(e) {
            let totalRoll = parseFloat($('#total_roll').val()) || 0;
            let totalWeight = parseFloat($('#total_weight').val()) || 0;

            let tableRoll = 0;
            let tableWeight = 0;

            $('.roll-input').each(function() {
                tableRoll += parseFloat($(this).val()) || 0;
            });
            $('.weight-input').each(function() {
                tableWeight += parseFloat($(this).val()) || 0;
            });

            // Check if any roll/weight fields are empty
            let emptyFields = false;
            $('.roll-input, .weight-input').each(function() {
                if ($(this).val() === '' || $(this).val() === null) {
                    emptyFields = true;
                }
            });

            if (emptyFields) {
                e.preventDefault();
                Swal.fire('Validation Error', 'Please fill all roll and weight fields', 'error');
                return false;
            }

            if (Math.abs(tableRoll - totalRoll) > 0.1) {
                e.preventDefault();
                Swal.fire('Validation Error',
                    `Total Roll (${totalRoll}) does not match Table Roll Sum (${tableRoll.toFixed(1)})`,
                    'error');
                return false;
            }
            
            if (Math.abs(tableWeight - totalWeight) > 0.01) {
                e.preventDefault();
                Swal.fire('Validation Error',
                    `Total Weight (${totalWeight}) does not match Table Weight Sum (${tableWeight.toFixed(3)})`,
                    'error');
                return false;
            }
        });

    }); // End Document Ready
    // --- 10. FINAL TOTAL MATCH VALIDATION ---
$('#invoiceForm').on('submit', function (e) {

    let totalRollEntered = parseFloat($('#total_roll').val()) || 0;
    let totalWeightEntered = parseFloat($('#total_weight').val()) || 0;

    let tableRollTotal = 0;
    let tableWeightTotal = 0;

    let emptyFields = false;

    // SUM Roll + Check Empty
    $('.roll-input').each(function () {
        let v = $(this).val();
        if (v === "" || v === null) emptyFields = true;
        tableRollTotal += parseFloat(v) || 0;
    });

    // SUM Weight + Check Empty
    $('.weight-input').each(function () {
        let v = $(this).val();
        if (v === "" || v === null) emptyFields = true;
        tableWeightTotal += parseFloat(v) || 0;
    });

    // If any empty field
    if (emptyFields) {
        e.preventDefault();
        Swal.fire({
            icon: "error",
            title: "Missing Data",
            text: "Please fill all Roll and Weight fields before submitting."
        });
        return false;
    }

    // FORMAT totals
    tableRollTotal = parseFloat(tableRollTotal.toFixed(3));
    tableWeightTotal = parseFloat(tableWeightTotal.toFixed(3));

    // CHECK ROLL mismatch
    if (tableRollTotal !== totalRollEntered) {
        e.preventDefault();
        Swal.fire({
            icon: "error",
            title: "Roll Count Mismatch",
            html: `
                <b>Total Roll entered:</b> ${totalRollEntered} <br>
                <b>Total Roll from table:</b> ${tableRollTotal}
            `
        });
        return false;
    }

    // CHECK WEIGHT mismatch
    if (tableWeightTotal !== totalWeightEntered) {
        e.preventDefault();
        Swal.fire({
            icon: "error",
            title: "Weight Mismatch",
            html: `
                <b>Total Weight entered:</b> ${totalWeightEntered} <br>
                <b>Total Weight from table:</b> ${tableWeightTotal}
            `
        });
        return false;
    }

    // IF EVERYTHING MATCH → ALLOW SUBMIT
    return true;
});

</script>

    @endsection
</body>

</html>