<!DOCTYPE html>
<html lang="en">

<head>
   <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{ asset('images/logo-black.png') }}" type="image/png"/>
    <title>Edit Client</title>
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
                        <h1 class="text-center mb-4">Edit Client</h1>
                        <form action="/update_client/{{ $client->id }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="client_name" class="form-label">Client Name</label>
                                <input type="text" id="client_name" name="client_name" value="{{ $client->client_name }}"
                                    class="form-control" required>
                            </div>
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
                            <div class="form-group">
                                <label for="city_name" class="form-label">City</label>
                                <select id="city_name" name="city_name" class="form-control" required>
                                    <option value="">Select City</option>
                                    @foreach($cities as $city_name)
                                        <option value="{{ $city_name }}">{{ $city_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="city_state" class="form-label">State</label>
                                <select id="city_state" name="city_state" class="form-control" required>
                                    <option value="">Select State</option>
                                    @foreach($states as $state)
                                        <option value="{{ $state }}">{{ $state }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="client_gstNo" class="form-label">Client GST Number</label>
                                <input type="text" id="client_gstNo" name="client_gstNo"
                                    value="{{ $client->client_gstNo }}" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="client_phoneNumber" class="form-label">Client Phone Number</label>
                                <input type="tel" id="client_phoneNumber" name="client_phoneNumber"
                                    value="{{ $client->client_phoneNumber }}" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-update">Update</button>
                            <a href="{{ route('clientList') }}" class="btn btn-secondary btn-back mt-3">Back</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </body>
    <script>
               $(document).ready(function() {
        // AJAX call to fetch state based on selected city
        $('#city_name').change(function() {
            var cityName = $(this).val();

            $.ajax({
                url: '/get_state/' + cityName, // Adjust the URL according to your route
                method: 'GET',
                success: function(response) {
                    // Populate the state select box with the fetched state
                    $('#city_state').html('<option value="' + response.state + '">' + response.state + '</option>');
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        });
    });
    </script>

    </html>
@endsection
