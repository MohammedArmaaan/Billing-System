<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{ asset('images/logo-black.png') }}" type="image/png"/>
    <title>Client Registration Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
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
        }
    </style>
</head>

<body>
    @extends('Admin.layouts.main')

    @section('main-container')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid">
                <h1>Add Product</h1>
            </div>
            <div class="card">
                <div class="card-body">
                    <form id="product-form" action="{{ route('saveProduct') }}" method="POST">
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
                            <label for="product_name">Product Name</label>
                            <input type="text" id="product_name" name="product_name" placeholder="Enter product name" required>
                        </div>
                        <div class="form-group">
                            <label for="product_description">Product Description</label>
                            <input type="text" id="product_description" name="product_description" placeholder="Enter product description" required>
                        </div>
                        <div class="form-group">
                            <label for="hsn_code">Product HSN Code</label>
                            <input type="text" id="hsn_code" name="hsn_code" placeholder="Enter product HSN code" required>
                        </div>
                        <div class="form-group">
                            <label for="product_amount">Product Amount</label>
                            <input type="number" id="product_amount" name="product_amount" placeholder="Enter product amount" required>
                        </div>
                        <div class="submit-button">
                            <button type="submit">Submit</button>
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
        <p class="footer-text">Designed by <i class="fas fa-heart"></i> SNM Techcraft Innovation</p>
    </footer>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            if ($('.alert-success').length > 0) {
                setTimeout(function() {
                    $('.alert-success').fadeOut('slow');
                }, 3000);
            }
            if ($('.alert-danger').length > 0) {
                setTimeout(function() {
                    $('.alert-danger').fadeOut('slow');
                }, 3000);
            }
        });
    </script>
</body>

</html>
@endsection
