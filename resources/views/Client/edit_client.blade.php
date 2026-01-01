<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{ asset('public/images/logo-black.png') }}" type="image/png"/>
    <title>Edit Client</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            max-width: 600px;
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
            position: relative;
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

        /* Suggestion box */
        #citySuggestions {
            z-index: 999;
            max-height: 150px;
            overflow-y: auto;
            position: absolute;
            width: 100%;
            background: #fff;
            border: 1px solid #ddd;
            display: none;
            border-radius: 5px;
        }

        #citySuggestions .list-group-item {
            cursor: pointer;
        }

        #citySuggestions .list-group-item:hover {
            background-color: #f0f0f0;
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
                    <h1 class="text-center mb-4">Edit Client</h1>

                    <form action="{{ route('updateClient', $client->id) }}" method="POST">
                        @csrf

                        <!--<div class="form-group">-->
                        <!--    <label for="client_name" class="form-label">Client Name</label>-->
                        <!--    <input type="text" id="client_name" name="client_name"-->
                        <!--           value="{{ $client->client_name }}" class="form-control" required>-->
                        <!--</div>-->

                        <div class="form-group">
                            <label for="client_firmName" class="form-label">Firm Name</label>
                            <input type="text" id="client_firmName" name="client_firmName"
                                   value="{{ $client->client_firmName }}" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="client_address" class="form-label">Client Address</label>
                            <input type="text" id="client_address" name="client_address"
                                   value="{{ $client->client_address }}" class="form-control" required>
                        </div>

                        <!-- City input with live suggestions -->
                        <div class="form-group position-relative">
                            <label for="city_name" class="form-label">City</label>
                            <input type="text" id="city_name" name="city_name"
                                   value="{{ $client->client_city }}" class="form-control"
                                   placeholder="Type city name" autocomplete="off" required>
                            <div id="citySuggestions" class="list-group"></div>
                        </div>

                        <!-- Auto-filled State -->
                        <div class="form-group">
                            <label for="city_state" class="form-label">State</label>
                            <input type="text" id="city_state" name="city_state"
                                   value="{{ $client->client_state }}" class="form-control"
                                   placeholder="Auto-filled state" readonly required>
                        </div>

                        <div class="form-group">
                            <label for="client_gstNo" class="form-label">Client GST Number</label>
                            <input type="text" id="client_gstNo" name="client_gstNo"
                                   value="{{ $client->client_gstNo }}" class="form-control" required>
                        </div>

                        <!--<div class="form-group">-->
                        <!--    <label for="client_phoneNumber" class="form-label">Client Phone Number</label>-->
                        <!--    <input type="tel" id="client_phoneNumber" name="client_phoneNumber"-->
                        <!--           value="{{ $client->client_phoneNumber }}" class="form-control" required>-->
                        <!--</div>-->

                        <button type="submit" class="btn btn-primary btn-update">Update</button>
                        <a href="{{ route('clientList') }}" class="btn btn-secondary btn-back mt-3">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

<!-- jQuery & Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
$(document).ready(function() {

    // City suggestion search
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
                                <a href="#" class="list-group-item list-group-item-action city-option"
                                   data-city="${city.city_name}" data-state="${city.city_state}">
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

    // When user clicks a suggestion
    $(document).on('click', '.city-option', function(e) {
        e.preventDefault();
        let city = $(this).data('city');
        let state = $(this).data('state');

        $('#city_name').val(city);
        $('#city_state').val(state);
        $('#citySuggestions').hide();
    });

    // Hide suggestions when clicked outside
    $(document).click(function(e) {
        if (!$(e.target).closest('#city_name, #citySuggestions').length) {
            $('#citySuggestions').hide();
        }
    });
});
</script>

</body>
</html>
