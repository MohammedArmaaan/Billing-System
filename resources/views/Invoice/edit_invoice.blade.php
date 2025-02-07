<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{ asset('images/logo-black.png') }}" type="image/png"/>
    <title>Edit Invoice</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hidden {
            display: none;
        }

        /* Styling for labels */
        label {
            display: block;
            margin-bottom: 5px;
        }

        /* Styling for checkboxes */
        input[type="checkbox"] {
            margin-bottom: 10px;
        }

        /* General body styling */
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        /* Container styling */
        .container {
            max-width: 800px;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        /* Header styling */
        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }

        /* Form group styling */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        /* Input styling */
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

        /* Submit button styling */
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

        /* Footer styling */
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

        /* Additional styling for smaller screens */
        @media (max-width: 600px) {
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

body {
    font-family: Arial, sans-serif; /* Set a nicer font for the body */
    margin: 20px; /* Add some margin around the body */
}

.radio-container {
    display: flex;
    align-items: center; /* Aligns items vertically centered */
    margin-bottom: 10px; /* Add space below the radio buttons */
}

.radio-container label {
    margin-right: 40px; /* Add space between radio buttons */
}

.inline-input {
    display: flex; /* Use flexbox to align label and input inline */
    align-items: center; /* Center the label and input vertically */
    margin-top: 10px; /* Add some space above the input field */
}

.hidden {
    display: none; /* Keep this for hiding elements */
}








    /* Basic table styling */
    /* table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 8px;
        text-align: left;
        border: 1px solid #ddd;
    } */

    /* For smaller screens */
    @media screen and (max-width: 768px) {
        /* Make table scroll horizontally */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Stack the table cells under each other on very small screens */
        td, th {
            display: block;
            width: 100%;
        }

        /* Add padding and remove border for better readability */
        td {
            border: none;
            padding-left: 50%;
            position: relative;
        }

        /* Add a label before the table data to make it more understandable */
        td:before {
            content: attr(data-label);
            position: absolute;
            left: 0;
            top: 0;
            padding: 8px;
            background-color: #f8f8f8;
            font-weight: bold;
        }

        tr {
            display: block;
            margin-bottom: 1rem;
        }
        .table {
    width: 100%;
    max-width: 100%;
    margin-bottom: 20px;
    display: flex;

    justify-content: space-between;
}
td {
    height: 34px;
    border: none;
    margin-top: 3rem;
    border-top: none !important;
    border-bottom: none !important;
}

th {    margin-top: 3rem;
    height: 34px;
    border: none;
    border-bottom: none !important;

}


/* th {
            display: none;
        } */
    }
    </style>
</head>

<body>

    @extends('Admin.layouts.main')

    @section('main-container')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="card">
                <div class="container">
                    <h1 class="text-center mb-4">Edit Invoice</h1>
                        <form action="{{ route('updateInvoice', ['id' => $invoice->id]) }}" method="POST">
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

                            <div class="form-group">
                                <label for="client_id">Client Name</label>
                                <select class="form-control" id="client_id" name="client_id">
                                    <option value="">Select Client</option> <!-- Default non-select option -->
                                    @foreach ($client_data as $client)
                                        <option value="{{ $client->id }}" data-city="{{ $client->client_city }}"
                                            {{ $invoice->client_id == $client->id ? 'selected' : '' }}>
                                            {{ $client->client_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="knitting">Knitting</label>
                                <input type="text" id="knitting" name="knitting" class="form-control"
                                    placeholder="Enter knitting details"
                                    value="{{ old('knitting', $invoice->knitting ?? '') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="marking">Marking</label>
                                <input type="text" id="marking" name="marking" class="form-control"
                                    placeholder="Enter marking details"
                                    value="{{ old('marking', $invoice->marking ?? '') }}" required>
                            </div>

                            <!-- Add this heading for the "Diameter" section -->
                            <div class="form-group shadow p-3 mb-4 bg-white rounded">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h4 class="mt-4">Diameter Section</h4>
                                    <button type="button" id="add-diameter" class="btn btn-outline-primary">
                                        <i class="fas fa-plus"></i> <!-- Font Awesome Plus Icon -->
                                    </button>
                                </div>

                                <div id="diameter-container" class="mt-3">
                                    <!-- Default Diameter Section -->
                                    <div class="diameter-section">
                                        <div class="form-group">
                                            <label for="diameter_name1">Diameter Type Name 1</label>
                                            <input type="text" name="diameter_name1" class="form-control" value="{{ old('diameter_name1', $invoice->diameter_name1 ?? '')}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="diameter">Diameter 1</label>
                                            <input type="text" name="daimeter1" class="form-control" value="{{ old('daimeter1', $invoice->daimeter1 ?? '') }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="quantity">Quantity 1</label>
                                            <input type="text" name="quantity1" class="form-control"value="{{ old('quantity1', $invoice->quantity1 ?? '') }}">
                                        </div>
                                    </div>

                                    <!-- Placeholder for the heading that appears below the first form -->
                                    <div id="heading-placeholder"></div>

                                    <!-- Container for Additional Diameter Sections -->
                                    <div id="additional-diameters"></div>
                                </div>
                            </div>

                             {{-- i want to implements checkbox for this section --}}
                             <h4>Select any one option:</h4>
                                <div class="radio-container">
                                    <label>
                                        <input type="radio" id="comp" name="options" value="comp"
                                                onclick="toggleFields()"
                                                {{ old('options', $invoice->options ?? 'comp') == 'comp' ? 'checked' : '' }}>
                                        Compact
                                    </label>
                                    <label>
                                        <input type="radio" id="cal" name="options" value="cal"
                                                onclick="toggleFields()"
                                                {{ old('options', $invoice->options ?? 'comp') == 'cal' ? 'checked' : '' }}>
                                        Calendar
                                    </label>

                                    <div id="comp_cal_cm_container" class="{{ old('options', $invoice->options ?? 'comp') == 'comp' || old('options', $invoice->options ?? 'cal') == 'cal' ? '' : 'hidden' }} inline-input">
                                        <label id="valueLabel" for="comp_cal_cm">
                                            {{ old('options', $invoice->options ?? 'comp') == 'comp' ? 'Compact Value' : 'Calendar Value' }}
                                        </label>
                                        <input type="text" id="comp_cal_cm" name="comp_cal_cm"
                                                value="{{ old('comp_cal_cm', $invoice->comp_cal_cm ?? '') }}">
                                    </div>
                                </div>

                            <div class="form-group mt-4">
                                <label for="dc_number">DC Number</label>
                                <input type="number" id="dc_number" name="dc_number" class="form-control" placeholder="Enter dc number" required value="{{ old('dc_number', $newDcNumber) }}">
                            </div>


                            <div class="form-group mt-4">
                                <label for="notes">Notes</label>
                                <textarea id="notes" name="notes" class="form-control" placeholder="Enter notes" rows="4">{{ old('notes', $invoice->notes ?? '') }}</textarea>
                            </div>


                             <div class="form-group add mt-5">
                                <input type="radio" id="default_address" name="address_type" value="false" class="address-option-radio" checked>
                                <label for="default_address">Default Address</label>

                                <input type="radio" id="shipping_new_address" name="address_type" value="true" class="address-option-radio">
                                <label for="shipping_new_address">Add New Shipping Address</label>
                            </div>


                            <div class="form-group" id="shipping-address-container" style="display: none;">
                                <label for="shipping_name">Buyer Name (Bill To)</label>
                                <input type="text" id="shipping_name" name="shipping_name" class="form-control" placeholder="Enter buyer name"
                                       value="{{ old('shipping_name', $invoice->shipping_name ?? '') }}">

                                <label for="shipping_address">Shipping Address</label>
                                <textarea id="shipping_address" name="shipping_address" class="form-control" placeholder="Enter shipping address details">{{ old('shipping_address', $invoice->shipping_address ?? '') }}</textarea>

                                <label for="shipping_city_name" class="form-label mt-3">City</label>
                                <select id="shipping_city_name" name="shipping_city_name" class="form-control">
                                    <option value="">Select City</option>
                                    @foreach($cities as $city_name)
                                        <option value="{{ $city_name }}" {{ old('shipping_city_name', $invoice->shipping_city_name ?? '') == $city_name ? 'selected' : '' }}>
                                            {{ $city_name }}
                                        </option>
                                    @endforeach
                                </select>

                                <label for="shipping_city_state" class="form-label mt-3">State</label>
                                <select id="shipping_city_state" name="shipping_city_state" class="form-control">
                                    <option value="">Select State</option>
                                    @foreach($states as $state)
                                        <option value="{{ $state }}" {{ old('shipping_city_state', $invoice->shipping_city_state ?? '') == $state ? 'selected' : '' }}>
                                            {{ $state }}
                                        </option>
                                    @endforeach
                                </select>

                                <label for="shipping_gstNo" class="form-label mt-4">Shipping GST Number</label>
                                <input type="text" id="shipping_gstNo" name="shipping_gstNo" placeholder="Enter Shipping GST number"
                                       value="{{ old('shipping_gstNo', $invoice->shipping_gstNo ?? '') }}">

                                <label for="shipping_phoneNumber" class="form-label mt-3">Shipping Phone Number</label>
                                <input type="tel" id="shipping_phoneNumber" name="shipping_phoneNumber" placeholder="Enter shipping phone number"
                                       value="{{ old('shipping_phoneNumber', $invoice->shipping_phoneNumber ?? '') }}">
                            </div>

                            <div class="form-group">
                                <button type="button" id="add-product-btn" class="btn btn-primary">Add Product</button>
                            </div>

                            <div class="row mt-5">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="total_roll">Total Roll</label>
                                        <input type="number" id="total_roll" name="total_roll" class="form-control" placeholder="Enter Total Roll"
                                               value="{{ old('total_roll', $invoice->total_roll ?? '') }}" required>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="total_weight">Total Weight</label>
                                        <input type="number" id="total_weight" name="total_weight" class="form-control" placeholder="Enter Total Weight"
                                               value="{{ old('total_weight', $invoice->total_weight ?? '') }}" required>
                                    </div>
                                </div>
                            </div>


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
                                    @if ($invoice_product->isEmpty())
                                        <tr>
                                            <td>1</td>
                                            <td>
                                                <select name="product_name[]" class="form-control product-select" required>
                                                    <option value="">Select Product</option>
                                                    @foreach ($product_data as $prod)
                                                        <option value="{{ $prod->product_name }}">
                                                            {{ $prod->product_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td><input type="number" name="roll[]" class="form-control roll-input" value="" required></td>
                                            <td><input type="checkbox" name="custom_rate[]" class="custom-rate-checkbox"></td>
                                            <td><input type="tel" name="price[]" class="form-control price-input" value="" required readonly></td>
                                            <td><input type="number" name="weight[]" class="form-control weight-input" value="" required></td>
                                            <td><input type="number" name="total_amount[]" class="form-control total-amount-input" value="" readonly></td>
                                            <td><button type="button" class="btn btn-danger delete-product-btn">Delete</button></td>
                                        </tr>
                                    @else
                                        @foreach ($invoice_product as $index => $product)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <select name="product_name[]" class="form-control product-select" required>
                                                        <option value="">Select Product</option>
                                                        @foreach ($product_data as $prod)
                                                            <option value="{{ $prod->product_name }}"
                                                                {{ (old("product_name.$index") == $prod->id || $product->product_name == $prod->product_name) ? 'selected' : '' }}>
                                                                {{ $prod->product_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td><input type="number" name="roll[]" class="form-control roll-input" value="{{ old("roll.$index", $product->roll) }}" required></td>
                                                <td><input type="checkbox" name="custom_rate[]" class="custom-rate-checkbox" style="margin: 10px 35px;" {{ old("custom_rate.$index", $product->custom_rate) ? 'checked' : '' }}></td>
                                                <td><input type="number" name="price[]" class="form-control price-input" value="{{ old("price.$index", $product->price) }}" ></td>
                                                <td><input type="number" name="weight[]" class="form-control weight-input" value="{{ old("weight.$index", $product->weight) }}" ></td>
                                                <td><input type="number" name="total_amount[]" class="form-control total-amount-input" value="{{ old("total_amount.$index", $product->total_amount) }}" readonly></td>
                                                <td><button type="button" class="btn btn-danger delete-product-btn">Delete</button></td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>




                            <div class="form-group">
                                <label for="before_Tax_Amount">Total Amount Without Tax</label>
                                <input type="text" id="before_Tax_Amount" name="before_Tax_Amount" class="form-control" value="{{ $invoice->before_Tax_Amount ?? '' }}" readonly>
                            </div>


                            <div class="form-group vol">
                                <label for="show-tax">Tax Invoice</label>
                                <input type="checkbox" name="tax_invoice" id="show-tax" class="tax_invoice" {{ old('tax_invoice', $invoice->tax_invoice) ? 'checked' : '' }}>
                            </div>


                            <div class="form-group">
                                <div class="form-group" id="tax-inputs" class="{{ old('tax_invoice') ? '' : 'hidden' }}">
                                    <div id="cgst-sgst-group" class="{{ old('tax_invoice') && (old('cgst') || old('sgst')) ? '' : 'hidden' }}">
                                        <label for="cgst">CGST</label>
                                        <input type="number" id="cgst" name="cgst" class="form-control"
                                            placeholder="Enter CGST rate" value="{{ old('cgst', $invoice->cgst) }}" readonly><br>

                                        <label for="sgst">SGST</label>
                                        <input type="number" id="sgst" name="sgst" class="form-control"
                                            placeholder="Enter SGST rate" value="{{ old('sgst', $invoice->sgst) }}" readonly><br>
                                    </div>

                                    <div id="igst-group" class="{{ old('tax_invoice') && old('igst') ? '' : 'hidden' }}">
                                        <label for="igst">IGST</label>
                                        <input type="number" id="igst" name="igst" class="form-control"
                                            placeholder="Enter IGST" value="{{ old('igst', $invoice->igst) }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div id="product-group" class="{{ old('product_amount') ? '' : 'hidden' }}">
                                <input type="number" id="product_amount" name="product_amount"
                                    class="form-control" value="{{ old('product_amount') }}" readonly><br>
                            </div>

                            <div class="form-group">
                                <label for="after_Tax_Amount">Total Amount With Tax</label>
                                <input type="text" id="after_Tax_Amount" name="after_Tax_Amount" class="form-control"
                                    value="{{ old('after_Tax_Amount', $invoice->after_Tax_Amount) }}" readonly>
                            </div>

                            {{-- <div class="form-group">
                        <label for="total_amount">Total Amount</label>
                        <input type="text" id="total_amount" name="total_amount" class="form-control"
                            placeholder="Enter total amount details" required readonly>
                    </div> --}}

                            <div class="form-group">
                                <button type="submit" value="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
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
            {{-- <p class="footer-text">Designed by <i class="fas fa-heart"></i> SNM Techcraft Innovation</p> --}}
        </footer>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

        <script>
            $(document).ready(function() {
                // Automatically hide success and error messages after 3 seconds
                if ($('.alert-success').length > 0) {
                    setTimeout(function() {
                        $('.alert-success').fadeOut('slow');
                    }, 5000);
                }
                if ($('.alert-danger').length > 0) {
                    setTimeout(function() {
                        $('.alert-danger').fadeOut('slow');
                    }, 5000);
                }

 // Update product price based on selected product
        $('#product_id').change(function() {
            var productId = $(this).val(); // Get the selected product ID

            $.ajax({
                url: '/get_productJson/' + productId, // URL to your Laravel route/controller method
                method: 'GET',
                success: function(response) {
                    var productPrice = response.product_amount; // Assuming the response contains product details
                    $('#product_amount').val(productPrice); // Update the product amount field
                    var quantity = $('#quantity').val();
                    var beforeTaxAmount = productPrice * 0;
                    $('#before_Tax_Amount').val(beforeTaxAmount); // Update the before tax amount
                    calculateTotalAmount();
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        });


        // Calculate total amount when quantity is changed
        $('#quantity').on('input', function() {
            var productPrice = $('#product_amount').val();
            var quantity = $(this).val();
            var beforeTaxAmount = productPrice * quantity;
            $('#before_Tax_Amount').val(beforeTaxAmount); // Update the before tax amount
            calculateTotalAmount();
        });

        // Calculate total amount and apply taxes if checkbox is checked
        $('#show-tax').change(function() {
            if ($(this).is(':checked')) {
                $('#cgst-sgst-group').removeClass('hidden');
                calculateTotalAmount();
                updateTaxInputs();
            } else {
                $('#cgst-sgst-group').addClass('hidden');
                $('#after_Tax_Amount').val($('#before_Tax_Amount').val()); // If checkbox is unchecked, total amount is same as before tax amount
            }
        });

        $(document).ready(function() {
    // Event listener for client selection change
    $('#client_id').change(function() {
        // Clear all previous details
        $('#product_id').val('');
        $('#product_amount').val('');
        $('#quantity').val('');
        $('#before_Tax_Amount').val('');
        $('#after_Tax_Amount').val('');
        $('#cgst').val('');
        $('#sgst').val('');
        $('#igst').val('');
        $('#show-tax').prop('checked', false);

        // Hide tax input fields
        $('#cgst-sgst-group').addClass('hidden');
        $('#igst-group').addClass('hidden');
    });
});
        // Function to calculate total amount with taxes

        function calculateTotalAmount() {
            var beforeTaxAmount = parseFloat($('#before_Tax_Amount').val());
            var cgst_temp = 0;
            var igst_temp = 0;
            var sgst_temp = 0;
            var totalAmount = 0;

            var selectedClient = $('#client_id').find(':selected');
            var clientAddress = selectedClient.data('city');

            // alert(">>>>>",clientAddress);
            if ($('#show-tax').is(':checked')) {
                if (clientAddress && clientAddress.toLowerCase().includes("ahmedabad")) {
                       // Calculate CGST and SGST only if checkbox is checked
                    cgst_temp = beforeTaxAmount * 0.025; // Assuming 2.5% CGST
                    sgst_temp = beforeTaxAmount * 0.025; // Assuming 2.5% SGST
                    $('#cgst').val(cgst_temp.toFixed(2));
                    $('#sgst').val(sgst_temp.toFixed(2));
                    totalAmount = beforeTaxAmount + cgst_temp + sgst_temp;

                }else{
                    igst_temp = beforeTaxAmount * 0.05; // Assuming 5% IGST
                    $('#igst').val(igst_temp.toFixed(2));
                    totalAmount = beforeTaxAmount + igst_temp;

                }
                updateTaxInputs();
            }
            $('#after_Tax_Amount').val(totalAmount.toFixed(2)); // Set total amount with taxes
        }
        function updateTaxInputs() {
                    var selectedClient = $('#client_id').find(':selected');
                    var clientAddress = selectedClient.data('city');
                    var cgstSgstGroup = $('#cgst-sgst-group');
                    var igstGroup = $('#igst-group');

                    if (clientAddress && clientAddress.toLowerCase().includes("ahmedabad")) {
                        cgstSgstGroup.removeClass('hidden');
                        igstGroup.addClass('hidden');
                    } else {
                        cgstSgstGroup.addClass('hidden');
                        igstGroup.removeClass('hidden');
                    }
                }
    });

    ////// Add Invoice Product Module  /////

    document.addEventListener('DOMContentLoaded', function () {
    let productCounter = 2; // Start counter at 2 since there's already one row
    const productTableBody = document.querySelector('#product-table tbody');
    const addProductBtn = document.getElementById('add-product-btn');

    // Function to calculate total amount for a single row
    function calculateTotalAmount(row) {
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const roll = parseFloat(row.querySelector('.roll-input').value) || 0;
        const weight = parseFloat(row.querySelector('.weight-input').value) || 0;
        const totalAmount = price * weight;
        row.querySelector('.total-amount-input').value = totalAmount.toFixed(2);

        // Update total amount without tax
        updateTotalAmountWithoutTax();
    }

    // Function to update total amount without tax
    function updateTotalAmountWithoutTax() {
        let totalAmountWithoutTax = 0;
        document.querySelectorAll('.total-amount-input').forEach(function (input) {
            totalAmountWithoutTax += parseFloat(input.value) || 0;
        });
        document.getElementById('before_Tax_Amount').value = totalAmountWithoutTax.toFixed(2);
    }

    // Event listener for product selection change
    productTableBody.addEventListener('change', function (e) {
        const target = e.target;
        if (target.classList.contains('product-select')) {
            const selectedOption = target.options[target.selectedIndex];
            const price = selectedOption.getAttribute('data-price');
            const priceInput = target.closest('tr').querySelector('.price-input');
            priceInput.value = price;

            // Calculate total amount when product changes
            calculateTotalAmount(target.closest('tr'));
        } else if (target.classList.contains('custom-rate-checkbox')) {
            handleCustomRateCheckboxChange(target);
        }
    });

    // Event listener for roll and weight input changes
    productTableBody.addEventListener('input', function (e) {
        const target = e.target;
        if (target.classList.contains('roll-input') || target.classList.contains('weight-input')) {
            calculateTotalAmount(target.closest('tr'));
        }
    });

    // Function to handle checkbox change event
    function handleCustomRateCheckboxChange(checkbox) {
        const row = checkbox.closest('tr');
        const priceInput = row.querySelector('.price-input');
        priceInput.readOnly = !checkbox.checked; // Toggle readonly attribute
        if (!checkbox.checked) {
            updatePriceAndTotalAmount(row); // Update price if unchecked
        }
    }

    // Function to update price and total amount
    function updatePriceAndTotalAmount(row) {
        const productSelect = row.querySelector('.product-select');
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
        const priceInput = row.querySelector('.price-input');
        if (priceInput.readOnly) {
            priceInput.value = price;
        }
        calculateTotalAmount(row);
    }

    // Function to add a new product row
    function addProductRow() {
        const newRow = document.createElement('tr');
        newRow.innerHTML =
            `<td>${productCounter}</td>
            <td>
                <select name="product_name[]" class="form-control product-select" required>
                    <option value="">Select Product</option>
                    @foreach ($product_data as $product)
                        <option value="{{ $product->product_name }}" data-price="{{ $product->product_amount }}">{{ $product->product_name }}</option>
                    @endforeach
                </select>
            </td>
            <td><input type="number" name="roll[]" class="form-control roll-input" required></td>
            <td><input type="checkbox" name="custom_rate[]" class="custom-rate-checkbox" style="margin: 10px 35px;"></td>
            <td><input type="tel" name="price[]" class="form-control price-input" required readonly></td>
            <td><input type="number" name="weight[]" class="form-control weight-input" required min="0" step="any"></td>
            <td><input type="number" name="total_amount[]" class="form-control total-amount-input" readonly></td>
            <td><button type="button" class="btn btn-danger delete-product-btn">Delete</button></td>
        `;
        productTableBody.appendChild(newRow);
        updatePriceAndTotalAmount(newRow); // Update price and total amount for the new row
        productCounter++;
    }

    // Event listener for adding a new product row
    addProductBtn.addEventListener('click', function () {
        const maxRows = 10; // Set maximum number of rows
        if (productCounter < maxRows) { // Check if maximum rows limit is not reached
            addProductRow();
        } else {
            alert('Maximum number of rows reached.');
        }
    });

    // Event listener for deleting a product row
    productTableBody.addEventListener('click', function (e) {
        const target = e.target;
        if (target.classList.contains('delete-product-btn')) {
            const row = target.closest('tr');
            row.remove();
            productCounter--; // Decrease counter when row is deleted
            updateRowNumbers(); // Update row numbers after deletion
            updateTotalAmountWithoutTax(); // Update total amount without tax
        }
    });

    // Function to update row numbers after deletion
    function updateRowNumbers() {
        const rows = productTableBody.querySelectorAll('tr');
        rows.forEach((row, index) => {
            row.querySelector('td').innerText = index + 1;
        });
    }

    // Initialize the first row
    updatePriceAndTotalAmount(productTableBody.querySelector('tr'));

    // Calculate and update weight fields based on total_weight and total_roll
    document.getElementById('total_roll').addEventListener('input', function () {
        updateWeightFields();
    });

    document.getElementById('total_weight').addEventListener('input', function () {
        updateWeightFields();
    });

    function updateWeightFields() {
        const totalRoll = parseFloat(document.getElementById('total_roll').value) || 0;
        const totalWeight = parseFloat(document.getElementById('total_weight').value) || 0;

        if (totalRoll > 0) {
            const weightPerRoll = totalWeight / totalRoll;
            document.querySelectorAll('.roll-input').forEach(function (input) {
                if (input.value) {
                    const roll = parseFloat(input.value) || 0;
                    const weightInput = input.closest('tr').querySelector('.weight-input');
                    weightInput.value = (roll * weightPerRoll).toFixed(2);
                    calculateTotalAmount(input.closest('tr'));
                }
            });
        }
    }


    // Update weight fields when roll inputs change
    productTableBody.addEventListener('input', function (e) {
        if (e.target.classList.contains('roll-input')) {
            updateWeightFields();
        }
    });
});

      // Function to handle the visibility of the shipping address fields
      document.addEventListener('DOMContentLoaded', function() {
    const defaultAddressRadio = document.getElementById('default_address');
    const newAddressRadio = document.getElementById('shipping_new_address');
    const shippingAddressContainer = document.getElementById('shipping-address-container');

    function resetShippingAddressFields() {
        document.getElementById('shipping_name').value = '';
        document.getElementById('shipping_address').value = '';
        document.getElementById('shipping_city_name').selectedIndex = 0;
        document.getElementById('shipping_city_state').selectedIndex = 0;
        document.getElementById('shipping_gstNo').value = '';
        document.getElementById('shipping_phoneNumber').value = '';
    }

    function handleAddressOptionChange() {
        if (newAddressRadio.checked) {
            shippingAddressContainer.style.display = 'block';
        } else {
            shippingAddressContainer.style.display = 'none';
            resetShippingAddressFields();
        }
    }

    // Attach event listeners to both radio buttons
    defaultAddressRadio.addEventListener('change', handleAddressOptionChange);
    newAddressRadio.addEventListener('change', handleAddressOptionChange);

    // Initialize the form based on the currently selected radio button
    handleAddressOptionChange();
});

   // AJAX call to fetch state based on selected city
   $('#shipping_city_name').change(function() {
            var stateName = $(this).val();

            $.ajax({
                url: '/get_city/' + stateName,
                method: 'GET',
                success: function(response) {
                    var stateSelect = $('#shipping_city_state');
                    stateSelect.empty(); // Clear existing options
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

        document.addEventListener('DOMContentLoaded', function() {
    const addDiameterButton = document.getElementById('add-diameter');
    const additionalDiametersContainer = document.getElementById('additional-diameters');
    const headingPlaceholder = document.getElementById('heading-placeholder');

    // Create an error message element
    const errorMessage = document.createElement('div');
    errorMessage.textContent = "You can only add one additional diameter section.";
    errorMessage.classList.add('alert', 'alert-danger', 'mt-3', 'd-none'); // Bootstrap classes for styling
    headingPlaceholder.appendChild(errorMessage); // Append it to the heading placeholder

    addDiameterButton.addEventListener('click', function() {
        // Check if there's already an additional diameter section
        const existingSections = additionalDiametersContainer.querySelectorAll('.diameter-section');

        if (existingSections.length === 0) {
            // Create the heading if it doesn't exist yet
            const heading = document.createElement('h4','mt-4');
            heading.textContent = "Add Another Diameter Section";
            // heading.classList.add('mt-4', 'text-success', 'animate__animated', 'animate__fadeInDown');
            headingPlaceholder.appendChild(heading); // Add it below the first form

            // Create a new diameter section if none exists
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

                <!-- Red X for removing the section -->
                <button type="button" class="btn btn-danger btn-sm position-absolute" style="top: -30px; right: 23px;" id="remove-diameter">
                    <i class="fas fa-times"></i> <!-- Font Awesome Cross Icon -->
                </button>
            `;

            // Append the new section to the container
            additionalDiametersContainer.appendChild(newDiameterSection);

            // Add event listener for removing the new section
            const removeButton = newDiameterSection.querySelector('#remove-diameter');
            removeButton.addEventListener('click', function() {
                newDiameterSection.remove();
                heading.remove(); // Remove the heading as well
                errorMessage.classList.add('d-none'); // Hide error message when the section is removed
            });

            errorMessage.classList.add('d-none'); // Hide error message if section is added successfully
        } else {
            // Show the error message if an attempt is made to add more than one section
            errorMessage.classList.remove('d-none');
        }
    });
});

function toggleFields() {
    const compRadio = document.getElementById('comp');
    const calRadio = document.getElementById('cal');
    const compCalCmContainer = document.getElementById('comp_cal_cm_container');
    const valueLabel = document.getElementById('valueLabel');

    // Show the input field only if one of the radio buttons is checked
    if (compRadio.checked || calRadio.checked) {
        compCalCmContainer.classList.remove('hidden');

        // Update the label based on which radio button is checked
        if (compRadio.checked) {
            valueLabel.innerText = 'Enter Compact Value:';
        } else if (calRadio.checked) {
            valueLabel.innerText = 'Enter Calendar Value:';
        }
    } else {
        // Hide the input field if neither is checked
        compCalCmContainer.classList.add('hidden');
    }
}

document.addEventListener('DOMContentLoaded', function () {
        const table = document.getElementById('product-table');

        table.addEventListener('change', function (e) {
            if (e.target.classList.contains('product-select')) {
                const row = e.target.closest('tr');
                const selectedOption = e.target.options[e.target.selectedIndex];
                const priceInput = row.querySelector('.price-input');

                // Set price to product's price if custom rate is unchecked
                const customRateCheckbox = row.querySelector('.custom-rate-checkbox');
                if (!customRateCheckbox.checked) {
                    priceInput.value = selectedOption.getAttribute('data-price');
                    calculateTotalAmount(row);
                }
            }
        });

        table.addEventListener('click', function (e) {
            if (e.target.classList.contains('custom-rate-checkbox')) {
                const row = e.target.closest('tr');
                const priceInput = row.querySelector('.price-input');

                // Enable or disable price input based on custom rate checkbox
                if (e.target.checked) {
                    priceInput.removeAttribute('readonly');
                    priceInput.value = ''; // Clear the price if custom rate is selected
                } else {
                    priceInput.setAttribute('readonly', true);
                    const selectedOption = row.querySelector('.product-select').options[row.querySelector('.product-select').selectedIndex];
                    priceInput.value = selectedOption.getAttribute('data-price'); // Set price from selected product
                }

                calculateTotalAmount(row);
            }
        });

        //custom rate are insert then multiple with weight
        table.addEventListener('input', function (e) {
            if (e.target.classList.contains('price-input') || e.target.classList.contains('weight-input')) {
                const row = e.target.closest('tr');
                calculateTotalAmount(row);
            }
        });
    });

    function calculateTotalAmount(row) {
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const weight = parseFloat(row.querySelector('.weight-input').value) || 0;
        const totalAmountInput = row.querySelector('.total-amount-input');

        totalAmountInput.value = price * weight;
    }





        </script>
    </body>

    </html>
@endsection
