<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="{{ asset('images/logo-black.png') }}" type="image/png" />
    <title>Payment Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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

        /* Custom styles for client search */
        .search-container {
            position: relative;
        }
        
        .suggestions-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 4px 4px;
            max-height: 250px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .suggestion-item {
            padding: 12px;
            cursor: pointer;
            border-bottom: 1px solid #f1f1f1;
        }
        
        .suggestion-item:hover {
            background-color: #f8f9fa;
        }
        
        .suggestion-item:last-child {
            border-bottom: none;
        }
        
        .client-name {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 4px;
        }
        
        .client-details {
            font-size: 12px;
            color: #666;
            line-height: 1.4;
        }
        
        .client-detail-item {
            margin-bottom: 2px;
        }
        
        .loading-spinner {
            padding: 10px;
            text-align: center;
            color: #007bff;
        }
        
        .no-results {
            padding: 10px;
            text-align: center;
            color: #6c757d;
            font-style: italic;
        }
        
        .client-info-card {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-top: 10px;
            display: none;
            border-left: 4px solid #007bff;
        }
        
        .info-label {
            font-weight: bold;
            color: #555;
            min-width: 120px;
            display: inline-block;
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

                            <!-- Search Client Section -->
                            <div class="form-group">
                                <label for="client_search">Search Firm Name</label>
                                <div class="search-container">
                                    <input type="text" class="form-control" id="client_search" 
                                           placeholder="Type client name to see suggestions" autocomplete="off">
                                    <div class="suggestions-dropdown" id="suggestions">
                                        <div class="loading-spinner" id="loadingSpinner" style="display: none;">
                                            <i class="fas fa-spinner fa-spin"></i> Searching...
                                        </div>
                                        <div class="no-results" id="noResults" style="display: none;">
                                            No clients found
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="client_id" name="client_id" value="">
                                
                                <!-- Selected Client Info -->
                                <div class="client-info-card" id="clientInfo">
                                    <h6 class="mb-3" style="color: #007bff;">Selected Client Information</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <!--<p class="mb-2">-->
                                            <!--    <span class="info-label">Client ID:</span> -->
                                            <!--    <span id="info_client_id">-</span>-->
                                            <!--</p>-->
                                            <p class="mb-2">
                                                <span class="info-label">Firm Name:</span> 
                                                <span id="info_client_firmName">-</span>
                                            </p>
                                            <!--<p class="mb-2">-->
                                            <!--    <span class="info-label">Phone Number:</span> -->
                                            <!--    <span id="info_client_phoneNumber">-</span>-->
                                            <!--</p>-->
                                             <p class="mb-2">
                                                <span class="info-label">GST No:</span> 
                                                <span id="info_client_gstNo">-</span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                           
                                            <p class="mb-2">
                                                <span class="info-label">Address:</span> 
                                                <span id="info_client_address">-</span>
                                            </p>
                                            <p class="mb-2">
                                                <span class="info-label">City/State:</span> 
                                                <span id="info_client_city_state">-</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="remaining_total_amount">Remaining Total Amount</label>
                                <input type="text" id="remaining_total_amount" class="form-control" readonly>
                            </div>

                            <div class="form-group">
                                <label for="payment_date_time">Payment Date and Time</label>
                                <input type="datetime-local" class="form-control" id="payment_date_time"
                                    name="payment_date_time">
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
                                                        <input type="radio" id="cash" name="payment_mode"
                                                            value="cash" required>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <label for="cash">Cash</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-3">
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <input type="radio" id="cheque" name="payment_mode"
                                                            value="cheque" required>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <label for="cheque">Cheque</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-3">
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <input type="radio" id="online" name="payment_mode"
                                                            value="online" required>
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
                                <label for="payment_mode_description">Payment Mode Description</label>
                                <input type="text" class="form-control" id="payment_mode_description"
                                    name="payment_mode_description">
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
            <p class="footer-text">Designed by <i class="fas fa-heart"></i> SNM Techcraft Innovation</p>
        </footer>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

        <script>
            $(document).ready(function() {
                // Auto-hide alerts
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

                // Client search functionality
                const searchInput = $('#client_search');
                const suggestionsBox = $('#suggestions');
                const loadingSpinner = $('#loadingSpinner');
                const noResults = $('#noResults');
                const clientIdInput = $('#client_id');
                const clientInfoCard = $('#clientInfo');
                const remainingAmountInput = $('#remaining_total_amount');
                
                let searchTimeout;

                // Show suggestions when typing in search input
                searchInput.on('input', function() {
                    const query = $(this).val().trim();
                    
                    // Clear previous timeout
                    clearTimeout(searchTimeout);
                    
                    if (query.length < 2) {
                        suggestionsBox.hide();
                        resetClientSelection();
                        return;
                    }

                    // Show loading spinner
                    loadingSpinner.show();
                    noResults.hide();
                    suggestionsBox.show();

                    // Debounce search to avoid too many requests
                    searchTimeout = setTimeout(() => {
                        searchClients(query);
                    }, 300);
                });

                // Search clients from backend
                function searchClients(query) {
                    $.ajax({
                        url: '{{ route("searchClients") }}',
                        type: 'GET',
                        data: {
                            term: query
                        },
                        success: function(clients) {
                            loadingSpinner.hide();
                            displaySuggestions(clients, query);
                        },
                        error: function(xhr, status, error) {
                            loadingSpinner.hide();
                            console.error('Search error:', error);
                            showNoResults();
                        }
                    });
                }

                // Display suggestions in the dropdown
                function displaySuggestions(clients, query) {
                    // Clear previous suggestions
                    suggestionsBox.find('.suggestion-item').remove();
                    
                    if (clients.length === 0) {
                        showNoResults();
                        return;
                    }

                    clients.forEach(client => {
                        const suggestionItem = $('<div class="suggestion-item"></div>');
                        
                        // Create detailed display with all client information
                        const clientDetails = `
                            <div class="client-details">
                                <div class="client-detail-item">
                                    <strong>Firm:</strong> ${client.client_firmName || 'N/A'}
                                </div>
                                <div class="client-detail-item">
                                    <strong>GST:</strong> ${client.client_gstNo || 'N/A'}
                                </div>
                                <div class="client-detail-item">
                                    <strong>Address:</strong> ${client.client_address || 'N/A'}
                                </div>
                            </div>
                        `;
                        
                        suggestionItem.html(clientDetails);
                        suggestionItem.data('client', client);
                        
                        suggestionItem.on('click', function() {
                            const selectedClient = $(this).data('client');
                            selectClient(selectedClient);
                        });
                        
                        suggestionsBox.append(suggestionItem);
                    });
                    
                    suggestionsBox.show();
                }

                // Select a client from suggestions
                function selectClient(client) {
                    searchInput.val(client.client_name);
                    clientIdInput.val(client.id);
                    suggestionsBox.hide();
                    
                    // Display client information
                    displayClientInfo(client);
                    
                    // Fetch remaining amount for this client
                    fetchRemainingAmount(client.id);
                    
                    // Show success feedback
                    searchInput.css('border-color', '#28a745');
                }

                // Display client information
                function displayClientInfo(client) {
                    $('#info_client_id').text(client.id);
                    $('#info_client_firmName').text(client.client_firmName || 'N/A');
                    $('#info_client_phoneNumber').text(client.client_phoneNumber || 'N/A');
                    $('#info_client_gstNo').text(client.client_gstNo || 'N/A');
                    $('#info_client_address').text(client.client_address || 'N/A');
                    
                    // Combine city and state
                    const cityState = [];
                    if (client.client_city) cityState.push(client.client_city);
                    if (client.client_state) cityState.push(client.client_state);
                    $('#info_client_city_state').text(cityState.join(', ') || 'N/A');
                    
                    clientInfoCard.show();
                }

                // Fetch remaining amount for client using named route
                function fetchRemainingAmount(clientId) {
                    const url = '{{ route("getRemainingAmount", ":id") }}'.replace(':id', clientId);
                    
                    $.ajax({
                        url: url,
                        type: 'GET',
                        success: function(response) {
                            remainingAmountInput.val('₹' + response.remaining_total_amount);
                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching remaining amount:', error);
                            remainingAmountInput.val('₹0.00');
                        }
                    });
                }

                // Reset client selection
                function resetClientSelection() {
                    clientIdInput.val('');
                    clientInfoCard.hide();
                    remainingAmountInput.val('');
                    searchInput.css('border-color', '#ddd');
                }

                // Show no results message
                function showNoResults() {
                    suggestionsBox.find('.suggestion-item').remove();
                    noResults.show();
                    suggestionsBox.show();
                }

                // Hide suggestions when clicking outside
                $(document).on('click', function(e) {
                    if (!$(e.target).closest('.search-container').length) {
                        suggestionsBox.hide();
                    }
                });

                // Keyboard navigation for suggestions
                searchInput.on('keydown', function(e) {
                    const items = suggestionsBox.find('.suggestion-item');
                    let activeItem = suggestionsBox.find('.suggestion-item.active');
                    
                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        if (activeItem.length === 0) {
                            items.first().addClass('active');
                        } else {
                            activeItem.removeClass('active').next().addClass('active');
                        }
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        if (activeItem.length === 0) {
                            items.last().addClass('active');
                        } else {
                            activeItem.removeClass('active').prev().addClass('active');
                        }
                    } else if (e.key === 'Enter') {
                        e.preventDefault();
                        if (activeItem.length > 0) {
                            activeItem.trigger('click');
                        }
                    } else if (e.key === 'Escape') {
                        suggestionsBox.hide();
                    }
                });

                // Form validation before submission
                $('#payment-form').on('submit', function(e) {
                    if (!clientIdInput.val()) {
                        e.preventDefault();
                        alert('Please select a client from the suggestions');
                        searchInput.focus();
                        return false;
                    }
                    
                    // Additional validation
                    const payAmount = parseFloat($('#pay_amount').val());
                    if (payAmount <= 0 || isNaN(payAmount)) {
                        e.preventDefault();
                        alert('Please enter a valid payment amount');
                        $('#pay_amount').focus();
                        return false;
                    }
                    
                    return true;
                });

                // Set current date and time as default
                const now = new Date();
                const formattedDateTime = now.toISOString().slice(0, 16);
                $('#payment_date_time').val(formattedDateTime);
            });
        </script>
    </body>
</html>
@endsection