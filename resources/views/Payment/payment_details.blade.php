<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{ asset('public/images/logo-black.png') }}" type="image/png"/>
    <title>Client Payment History</title>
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
                                    <h1 class="text-left mb-4">Client Payment History</h1>
                                </div>
                                {{-- <div class="col-md-6">
                                    <h1 class="text-left mb-4"><a href="{{ route('createProduct') }}"
                                            class="btn btn-success float-right ">Add New Product</a></h1>
                                </div> --}}
                            </div>
                            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                                <div class="breadcrumb-title pe-3">Payment</div>
                                <div class="ps-3">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb mb-0 p-0">
                                            <li class="breadcrumb-item"><a href="javascript:;"><i
                                                        class="bx bx-home-alt"></i></a>
                                            </li>
                                            <li class="breadcrumb-item active" aria-current="page">Client Payment History</li>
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

                                                    <th>Payment Number</th>
                                                    <th>Client Name</th>
                                                    <th>Payment Date & Time</th>
                                                    <th>Billing Date & Time</th>
                                                    <th>Payment Mode</th>
                                                    <th>Payment Mode Description</th>
                                                    <th>Invoice Amount</th>
                                                    <th>Remaining Total Amount</th>
                                                    <th>Pay Amount</th>
                                                    <th>Total Payment Amount</th>
                                                    <th>Description</th>
                                                    <th>Reviese Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $no = 1;
                                                @endphp
                                                @foreach ($client_payments as $payment)
                                                    <tr>
                                                        <td>{{ $payment->id }}</td>
                                                        <td>{{ $client_info->client_name }}</td>
                                                        <td>{{ $payment->payment_date_time }}</td>
                                                        <td>{{ $payment->billing_date }}</td>
                                                        <td>{{ $payment->payment_mode }}</td>
                                                        <td>{{ $payment->payment_mode_description }}</td>
                                                        <td>{{ $payment->invoice_amount }}</td>
                                                        <td>{{ $payment->remaining_total_amount }}</td>
                                                        <td>{{ $payment->pay_amount }}</td>
                                                        <td>{{ $payment->total_payment_amount }}</td>
                                                        <td> {{$payment->description}}</td>
                                                        <td>{{$payment->revies_amount}}</td>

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
