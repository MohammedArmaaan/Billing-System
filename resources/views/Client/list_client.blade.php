<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{ asset('public/images/logo-black.png') }}" type="image/png"/>
    <title>Client List</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .container {
            z margin-top: 30px;
            margin-top: 1.5rem;
        }

        .table thead th {
            background-color: #007bff;
            color: #fff;
        }

        .table tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        } */
    </style>
</head>

<body>
@extends('Admin.layouts.main')

@section('main-container')
<style>
    /* body {
        font-family: 'Helvetica Neue', Arial, sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 0;
    }

    .red {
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

    .client_list {
        text-align: end;
        max-width: 85%;
        margin-top: 1rem;
        margin-bottom: 0.5rem;
    }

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
    } */
</style>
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
                <h1 class="text-left mb-4">Client List</h1>
            </div>
            <div class="col-md-6">
                <h1 class="text-left mb-4"><a href="{{ route('createClient') }}" class="btn btn-success float-right ">Add New Client</a></h1>
            </div>
        </div>
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Client</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Client List</li>
                    </ol>
                </nav>
            </div>
            {{-- <div class="ms-auto">
                <div class="btn-group">
                    <button type="button" class="btn btn-primary">Settings</button>
                    <button type="button" class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">	<span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">	<a class="dropdown-item" href="javascript:;">Action</a>
                        <a class="dropdown-item" href="javascript:;">Another action</a>
                        <a class="dropdown-item" href="javascript:;">Something else here</a>
                        <div class="dropdown-divider"></div>	<a class="dropdown-item" href="javascript:;">Separated link</a>
                    </div>
                </div>
            </div> --}}
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>

                                <th >Sr No</th>
                                <!--<th >Client Name</th>-->
                                <th>Firm Name</th>
                                <th >Address</th>
                                <th >City</th>
                                <th >State</th>
                                <th >GST Number</th>
                                <!--<th >Phone Number</th>-->
                                <th >Action</th> <!-- Added action column -->
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $no = 1;
                            @endphp
                            @foreach ($clients as $client)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <!--<td>{{ $client->client_name }}</td>-->
                                <td>{{ $client->client_firmName }}</td>
                                <td>{{ $client->client_address }}</td>
                                <td>{{ $client->client_city }}</td>
                                <td>{{ $client->client_state }}</td>
                                <td>{{ $client->client_gstNo }}</td>
                                <!--<td>{{ $client->client_phoneNumber }}</td>-->
                                <td>
                                    <!-- Edit button -->
                                    <a href="{{ route('getClientById', $client->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                    <!-- Delete button (use caution with this action) -->
                                    <form action="{{ route('deleteClient', $client->id) }}" method="POST"
                                        style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this client?')">Delete</button>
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
</div></div></div></div>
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
