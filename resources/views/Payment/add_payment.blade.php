<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{ asset('images/logo-black.png') }}" type="image/png"/>
    <title>Payment Form</title>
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
                <h1>Add Payment</h1>
            </div>
            <div class="card">
                <div class="card-body">
                    <form id="payment-form" action="{{ route('savePayment') }}" method="POST">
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
                            <select class="form-control" id="client_id" name="client_id" required>
                                <option value="">Select Client</option>
                                @foreach ($client_data as $client)
                                    <option value="{{ $client->id }}">{{ $client->client_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="remaining_total_amount">Remaining Total Amount</label>
                            <input type="text" id="remaining_total_amount" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label for="payment_date_time">Payment Date and Time</label>
                            <input type="datetime-local" class="form-control" id="payment_date_time" name="payment_date_time">
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <div class="col-lg-2">
                                    <label>Payment Mode</label><br>
                                </div>
                                <div class="col-lg-10">
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="row">
                                                <div class="col-lg-3 payment">
                                                    <input type="radio" id="cash" name="payment_mode" value="cash" required>
                                                </div>
                                                <div class="col-lg-9">
                                                    <label for="cash">Cash</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <input type="radio" id="cheque" name="payment_mode" value="cash" required>
                                                </div>
                                                <div class="col-lg-9">
                                                    <label for="cheque">Cheque</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <input type="radio" id="online" name="payment_mode" value="cash" required>
                                                </div>
                                                <div class="col-lg-9">
                                                    <label for="online">Online</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="online_description">Payment Mode Description</label>
                            <input type="text" class="form-control" id="payment_mode_description" name="payment_mode_description">
                        </div>

                        <div class="form-group">
                            <label for="pay_amount">Pay Amount</label>
                            <input type="text" class="form-control" id="pay_amount" name="pay_amount" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Save Payment</button>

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


        // Update fields based on selected invoice
        $('#invoice_id').change(function() {
            var selectedOption = $(this).find('option:selected');
            var remainingAmount = selectedOption.attr('data-remaining');
            var invoiceAmount = selectedOption.attr('data-invoice');

            $('#remaining_total_amount').val(remainingAmount);
            $('#invoice_amount').val(invoiceAmount);
        });

        // Default remaining total amount if payment amount is not entered
        $('#payment_amount').change(function() {
            var paymentAmount = $(this).val();
            var remainingAmount = parseFloat($('#invoice_amount').val()) - parseFloat(paymentAmount);

            if (isNaN(remainingAmount)) {
                remainingAmount = parseFloat($('#invoice_amount').val());
            }

            $('#total_payment_amount').val(paymentAmount);
            $('#remaining_total_amount').val(remainingAmount.toFixed(2));
        });
    });

    function updateTotalPayment() {
        // Get the pay amount input value
        var payAmount = parseFloat(document.getElementById('pay_amount').value.trim());

        // Update the total payment amount field
        document.getElementById('total_payment_amount').value = payAmount.toFixed(2); // Adjust to your needs
    }

       // Fetch remaining total amount when client is selected
    $('#client_id').change(function() {
        var clientId = $(this).val();
        if (clientId) {
            $.ajax({
                url: '/get_remaining_amount/' + clientId,
                type: 'get',
                success: function(response) {
                    $('#remaining_total_amount').val(response.remaining_total_amount);
                },
                error: function(xhr) {
                    console.log(xhr.responseText); // Log any errors for debugging
                }
            });
        } else {
            $('#remaining_total_amount').val('');
        }
    });

    </script>
</body>

</html>
@endsection
