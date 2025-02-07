<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{ asset('images/logo-black.png') }}" type="image/png"/>
    <title>Edit Product</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom styles */
        body {
            background-color: #f8f9fa;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
        }

        .text-center {
            text-align: center !important;
            font-weight: 500;
            font-size: xx-large;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: bold;
        }

        .btn-update {
            width: 100%;
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-update:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .btn-back {
            width: 100%;
            background-color: #6c757d;
            border-color: #6c757d;
            color: #fff;
        }

        .btn-back:hover {
            background-color: #5a6268;
            border-color: #545b62;
            color: #fff;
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
                        <h1 class="text-center mb-4">Edit Product</h1>
                        <form action="{{ route('updateProduct', ['id' => $product->id]) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="product_name" class="form-label">Product Name</label>
                                <input type="text" id="product_name" name="product_name"
                                    value="{{ $product->product_name }}" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="product_description" class="form-label">Product Description</label>
                                <textarea id="product_description" name="product_description" class="form-control" required>{{ $product->product_description }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="hsn_code" class="form-label">HSN Code</label>
                                <input type="text" id="hsn_code" name="hsn_code" value="{{ $product->hsn_code }}"
                                    class="form-control" required>
                            </div>
                            {{-- <div class="form-group">
                                <label for="product_rate" class="form-label">Product Rate</label>
                                <input type="number" id="product_rate" name="product_rate"
                                    value="{{ $product->product_rate }}" class="form-control" required>
                            </div> --}}
                            <div class="form-group">
                                <label for="product_amount" class="form-label">Product Amount</label>
                                <input type="number" id="product_amount" name="product_amount"
                                    value="{{ $product->product_amount }}" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-update">Update Product</button>
                            <a href="{{ route('productList') }}" class="btn btn-secondary btn-back mt-3">Back to Product
                                List</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </body>

    </html>
@endsection
