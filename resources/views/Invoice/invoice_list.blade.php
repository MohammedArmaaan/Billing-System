<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="{{ asset('public/images/logo-black.png') }}" type="image/png" />
    <title>Invoice List</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .filter-btn {
    border-radius: 25px;
    padding: 8px 18px;
    margin-left: 5px;
    transition: all 0.2s ease;
}
div.dataTables_wrapper div.dataTables_length select {
    width: 50px !important;
    display: inline-block
}
.filter-btn.active {
    box-shadow: 0px 2px 8px rgba(0,0,0,0.2);
    transform: scale(1.05);
}

.dataTables_filter input {
    border-radius: 25px !important;
    border: 1px solid #ccc;
    padding: 6px 12px;
}

.dataTables_length select {
    border-radius: 8px !important;
    border: 1px solid #ccc;
    padding: 4px 8px;
}

.dataTables_paginate .pagination {
    justify-content: flex-end;
}

.dataTables_info {
    padding-top: 8px;
}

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
                                        <button type="button" class="btn btn-info filter-btn" data-filter="all">All
                                            Invoices</button>
                                        <button type="button" class="btn btn-success filter-btn" data-filter="tax">Tax
                                            Invoices</button>
                                        <button type="button" class="btn btn-warning filter-btn"
                                            data-filter="no-tax">Without Tax</button>
                                    </div>
                                </div>
                            </div>
                            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                                <div class="breadcrumb-title pe-3">Invoice</div>
                                <div class="ps-3">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb mb-0 p-0">
                                            <li class="breadcrumb-item"><a href="javascript:;"><i
                                                        class="bx bx-home-alt"></i></a></li>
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
                                                    <th>Sr No</th>
                                                    <th>Firm Name</th>
                                                    <th>GST Invoice No.</th>
                                                    <th>Without GST Invoice No.</th>
                                                    <th>Knitting</th>
                                                    <th>Marking</th>
                                                    <th>Quality</th>
                                                    <th>DC Number</th>
                                                    <th>Buyer New Address</th>
                                                    <th>Buyer Name (Bill To)</th>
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
                                                        <td>{{ optional($invoice->client)->client_firmName ?? 'N/A' }}</td>

                                                        {{-- ✅ Show separate GST & Non-GST invoice numbers --}}
                                                        <td>{{ $invoice->gst_invoice_no ?? '—' }}</td>
                                                        <td>{{ $invoice->invoice_no ?? '—' }}</td>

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
                                                        <td>{{ number_format($invoice->cgst, 2) }}</td>
                                                        <td>{{ number_format($invoice->sgst, 2) }}</td>
                                                        <td>{{ number_format($invoice->igst, 2) }}</td>
                                                        <td>{{ number_format($invoice->before_Tax_Amount, 2) }}</td>
                                                        <td>{{ number_format($invoice->after_Tax_Amount, 2) }}</td>
                                                        <td>{{ $invoice->invoice_date?->format('d-m-Y') }}</td>

                                                        {{-- ✅ Tax Invoice Download --}}
                                                        <td>
                                                            @if ($invoice->tax_invoice)
                                                                <a href="{{ route('invoicePDF', ['id' => $invoice->id]) }}"
                                                                    class="btn btn-info btn-sm">
                                                                    Download Invoice
                                                                </a>
                                                            @endif
                                                        </td>

                                                        {{-- ✅ Duplicate Invoice --}}
                                                        <td>
                                                            <a href="{{ route('duplicateInvoice', ['id' => $invoice->id]) }}?duplicate=true"
                                                                class="btn btn-warning btn-sm">
                                                                Duplicate Invoice
                                                            </a>
                                                        </td>

                                                        {{-- ✅ Without Tax Invoice --}}
                                                        <td>
                                                            @if (!$invoice->tax_invoice)
                                                                <a href="{{ route('withoutTaxInvoice', ['id' => $invoice->id]) }}"
                                                                    class="btn btn-primary btn-sm">
                                                                    Download Invoice
                                                                </a>
                                                            @endif
                                                        </td>

                                                        {{-- ✅ Delivery Challan --}}
                                                        <td>
                                                            <a href="{{ route('dehliveryChallanInvoice', ['id' => $invoice->id]) }}"
                                                                class="btn btn-success btn-sm">
                                                                Download Challan
                                                            </a>
                                                        </td>

                                                        {{-- ✅ Action Buttons --}}
                                                        <td>
                                                            <a href="{{ route('getInvoiceById', ['id' => $invoice->id]) }}"
                                                                class="btn btn-primary btn-sm">
                                                                Edit
                                                            </a>

                                                            <form action="{{ route('deleteInvoice', $invoice->id) }}"
                                                                method="POST" style="display:inline-block;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm"
                                                                    onclick="return confirm('Are you sure you want to delete this Invoice?')">
                                                                    Delete
                                                                </button>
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
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#example').DataTable({
        "pagingType": "simple_numbers",
        "lengthMenu": [10, 25, 50, 100],
        "language": {
            "search": "_INPUT_",
            "searchPlaceholder": "Search invoices..."
        },
        "dom":
            "<'row mb-3'<'col-sm-6'l><'col-sm-6 text-right'f>>" + // top row: length + search
            "<'row'<'col-sm-12'tr>>" + // table
            "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>" 
    });

    $('.filter-btn').on('click', function() {
        var filter = $(this).data('filter');

        $('.filter-btn').removeClass('active');
        $(this).addClass('active');

        if (filter === 'all') {
            table.rows().every(function() {
                $(this.node()).show();
            });
            table.column(7).visible(true); 
            table.draw(false);
        } 
        else if (filter === 'tax') {
            table.rows().every(function() {
                var tax = $(this.node()).data('tax');
                if (tax == 1 || tax === true) {
                    $(this.node()).show();
                } else {
                    $(this.node()).hide();
                }
            });
            table.column(7).visible(true); 
            table.draw(false);
        } 
        else if (filter === 'no-tax') {
            table.rows().every(function() {
                var tax = $(this.node()).data('tax');
                if (tax == 1 || tax === true) {
                    $(this.node()).hide();
                } else {
                    $(this.node()).show();
                }
            });
            table.column(7).visible(false); 
            table.draw(false);
        }
    });

    $('.alert-success').delay(3000).fadeOut('slow');
    $('.alert-danger').delay(3000).fadeOut('slow');
});
</script>

    </body>

    </html>
@endsection
