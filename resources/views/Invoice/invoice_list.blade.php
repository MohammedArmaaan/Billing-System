<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{ asset('images/logo-black.png') }}" type="image/png"/>
    <title>Invoice List</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>

    </style>
</head>
<body>
    @extends('Admin.layouts.main')

    @section('main-container')
        <div class="page-wrapper">
            <div class="page-content">
                <div class="page-content">
                    <div class="card">
                        <div class="container-fluid">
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
                            <div class="row">
                                <div class="col-md-6">
                                    <h1 class="text-left mb-4">Invoice List</h1>
                                </div>
                                <div class="col-md-6">
                                    <div class="float-right" style="margin-top: 40px;">
                                        <a href="{{ route('createInvoice') }}" class="btn btn-primary">Add New Invoice</a>
                                        <button type="button" class="btn btn-info filter-btn" data-filter="all">All Invoices</button>
                                        <button type="button" class="btn btn-success filter-btn" data-filter="tax">Tax Invoices</button>
                                        <button type="button" class="btn btn-warning filter-btn" data-filter="no-tax">Without Tax</button>
                                    </div>
                                </div>
                            </div>
                            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                                <div class="breadcrumb-title pe-3">Invoice</div>
                                <div class="ps-3">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb mb-0 p-0">
                                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Invoice List</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="example" class="table table-striped table-bordered" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Invoice Number</th>
                                                    <th>Client Firm Name</th>
                                                    <th>Knitting</th>
                                                    <th>Marking</th>
                                                    <th>Quality</th>
                                                    <th>DC Number</th>
                                                    <th>Buyer New Address</th>
                                                    <th>Buyer Name(Bill To)</th>
                                                    <th>Buyer Shipping Address</th>
                                                    <th>Buyer City</th>
                                                    <th>Buyer State</th>
                                                    <th>Buyer Shipping GST Number</th>
                                                    <th>Buyer Shipping Phone Number</th>
                                                    <th>Diameter</th>
                                                    <th>Tax Invoice</th>
                                                    <th>CGST Amount</th>
                                                    <th>SGST Amount</th>
                                                    <th>IGST Amount</th>
                                                    <th>Before Tax Amount</th>
                                                    <th>After Tax Amount</th>
                                                    <th>Invoice Date</th>
                                                    <th>Tax Invoice</th>
                                                    <th>Duplicate Invoice</th>
                                                    <th>Without Tax Invoice</th>
                                                    <th>Delivery Challan</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($invoice_data as $invoice)
                                                    <tr data-tax="{{ $invoice->tax_invoice }}">
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $invoice->client->client_firmName }}</td>
                                                        <td>{{ $invoice->knitting }}</td>
                                                        <td>{{ $invoice->marking }}</td>
                                                        <td>{{ $invoice->quality }}</td>
                                                        <td>{{ $invoice->dc_number }}</td>
                                                        <td>{{ $invoice->address_type ? 'Default' : 'New' }}</td>
                                                        <td>{{ $invoice->shipping_name }}</td>
                                                        <td>{{ $invoice->shipping_address }}</td>
                                                        <td>{{ $invoice->shipping_city_name }}</td>
                                                        <td>{{ $invoice->shipping_city_state }}</td>
                                                        <td>{{ $invoice->shipping_gstNo }}</td>
                                                        <td>{{ $invoice->shipping_phoneNumber }}</td>
                                                        <td>{{ $invoice->diameter }}</td>
                                                        <td>{{ $invoice->tax_invoice ? 'Yes' : 'No' }}</td>
                                                        <td>{{ $invoice->cgst }}</td>
                                                        <td>{{ $invoice->sgst }}</td>
                                                        <td>{{ $invoice->igst }}</td>
                                                        <td>{{ $invoice->before_Tax_Amount }}</td>
                                                        <td>{{ $invoice->after_Tax_Amount }}</td>
                                                        <td>{{ $invoice->invoice_date }}</td>

                                                        <td>
                                                            <!-- Conditionally display buttons -->
                                                            @if ($invoice->tax_invoice)
                                                                <a href="{{ route('invoicePDF', ['id' => $invoice->id]) }}" class="btn btn-info btn-sm">Download Invoice</a>
                                                            @endif
                                                        </td>

                                                        <td>
                                                            <!-- Duplicate Invoice Download button should always be displayed -->
                                                            @if ($invoice->tax_invoice)
                                                                <a href="{{ route('duplicateInvoice', ['id' => $invoice->id]) }}?duplicate=true" class="btn btn-warning btn-sm">Duplicate Invoice </a>
                                                            @else
                                                                <a href="{{ route('duplicateInvoice', ['id' => $invoice->id]) }}?duplicate=true" class="btn btn-warning btn-sm">Duplicate Invoice </a>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <!-- Conditionally display the Without Tax Invoice Download button -->
                                                            @if (!$invoice->tax_invoice)
                                                                <a href="{{ route('withoutTaxInvoice', ['id' => $invoice->id]) }}" class="btn btn-primary btn-sm">Download Invoice</a>
                                                            @endif
                                                        </td>

                                                        <td>
                                                            <!-- Delivery Challan Download -->
                                                            <a href="{{ route('dehliveryChallanInvoice', ['id' => $invoice->id]) }}" class="btn btn-success btn-sm">Download Challan</a>
                                                        </td>

                                                        <td>
                                                            <!-- Edit button -->
                                                            <a href="{{ route('getInvoiceById', ['id' => $invoice->id]) }}" class="btn btn-primary btn-sm">Edit</a>

                                                            <!-- Delete button (use caution with this action) -->
                                                            <form action="{{ route('deleteInvoice', $invoice->id) }}" method="POST" style="display: inline-block;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this Invoice?')">Delete</button>
                                                            </form>
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <script>
            $(document).ready(function() {
                // Initialize DataTable
                $('#example').DataTable();

                // Filter buttons click event
                $('.filter-btn').on('click', function() {
                    var filter = $(this).data('filter');

                    // Reset previous active state
                    $('.filter-btn').removeClass('active');
                    $(this).addClass('active');

                    // Show/hide rows based on filter
                    if (filter === 'all') {
                        $('#example tbody tr').show();
                    } else if (filter === 'tax') {
                        $('#example tbody tr').each(function() {
                            if ($(this).data('tax')) {
                                $(this).show();
                            } else {
                                $(this).hide();
                            }
                        });
                    } else if (filter === 'no-tax') {
                        $('#example tbody tr').each(function() {
                            if (!$(this).data('tax')) {
                                $(this).show();
                            } else {
                                $(this).hide();
                            }
                        });
                    }
                });

                // Delay alert messages
                if ($('.alert-success').length > 0) {
                    $('.alert-success').delay(3000).fadeOut('slow');
                }
                if ($('.alert-danger').length > 0) {
                    $('.alert-danger').delay(3000).fadeOut('slow');
                }
            });
        </script>
    </body>
</html>
@endsection
