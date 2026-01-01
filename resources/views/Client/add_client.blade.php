<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{ asset('public/images/logo-black.png') }}" type="image/png"/>
    <title>Add Client</title>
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
            <h1>Add Client</h1>
        </div>
        <div class="card">
            <div class="card-body">
                <form id="client-form" action="{{ route('saveClient') }}" method="POST">
                    @csrf
                    @if (session()->has('success'))
                        <div class="alert alert-success">
                            {{ session()->get('success') }}
                        </div>
                    @endif

                    <!--<div class="form-group">-->
                    <!--    <label for="client_name">Client Name</label>-->
                    <!--    <input type="text" id="client_name" name="client_name" placeholder="Enter client name" required>-->
                    <!--</div>-->

                    <div class="form-group">
                        <label for="client_firmName">Firm Name</label>
                        <input type="text" id="client_firmName" name="client_firmName" placeholder="Enter firm name" required>
                    </div>

                    <div class="form-group">
                        <label for="client_address">Client Address</label>
                        <input type="text" id="client_address" name="client_address" placeholder="Enter client address" required>
                    </div>

                    <!-- City input with live search -->
                    <div class="form-group position-relative">
                        <label for="city_name" class="form-label">City</label>
                        <input type="text" id="city_name" name="city_name" class="form-control" placeholder="Type city name" autocomplete="off" required>
                        <div id="citySuggestions" class="list-group"></div>
                    </div>

                    <!-- State input auto-filled -->
                    <div class="form-group">
                        <label for="city_state" class="form-label">State</label>
                        <input type="text" id="city_state" name="city_state" class="form-control" placeholder="Auto-filled state" readonly required>
                    </div>

                    <div class="form-group">
                        <label for="client_gstNo">Client GST Number</label>
                        <input type="text" id="client_gstNo" name="client_gstNo" placeholder="Enter GST number" required>
                    </div>

                    <!--<div class="form-group">-->
                    <!--    <label for="client_phoneNumber">Client Phone Number</label>-->
                    <!--    <input type="tel" id="client_phoneNumber" name="client_phoneNumber" placeholder="Enter phone number" required>-->
                    <!--</div>-->

                    <div class="submit-button">
                        <button type="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
$(document).ready(function() {

    // Show suggestions when typing in city field
    $('#city_name').on('keyup', function() {
        let query = $(this).val().trim();

        if (query.length >= 2) {
            $.ajax({
                url: "{{ route('searchCity') }}",
                type: "GET",
                data: { query: query },
                success: function(data) {
                    let suggestionBox = $('#citySuggestions');
                    suggestionBox.empty();

                    if (data.length > 0) {
                        suggestionBox.show();
                        data.forEach(function(city) {
                            suggestionBox.append(`
                                <a href="#" class="list-group-item list-group-item-action city-option" data-city="${city.city_name}" data-state="${city.city_state}">
                                    ${city.city_name} <small class="text-muted float-right">${city.city_state}</small>
                                </a>
                            `);
                        });
                    } else {
                        suggestionBox.hide();
                    }
                }
            });
        } else {
            $('#citySuggestions').hide();
        }
    });

    // When a suggestion is clicked
    $(document).on('click', '.city-option', function(e) {
        e.preventDefault();
        let city = $(this).data('city');
        let state = $(this).data('state');

        $('#city_name').val(city);
        $('#city_state').val(state);
        $('#citySuggestions').hide();
    });

    // Hide suggestions if clicked outside
    $(document).click(function(e) {
        if (!$(e.target).closest('#city_name, #citySuggestions').length) {
            $('#citySuggestions').hide();
        }
    });
});
</script>
</body>
</html>
