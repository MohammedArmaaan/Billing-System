<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceProductController;
use App\Http\Controllers\PaymentHistoryController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckAuth;


Route::get('/', function () {
    return view('welcome');
});

///// Public Api Routes  /////
Route::get('/admin', [AdminController::class, 'index'])->name('login');
Route::post('/admin_login', [AdminController::class, 'login'])->name('admin_login');

///// Middleware authenticvation are access Routes /////
Route::group(['middleware' => 'is_admin'], function () {
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard')->middleware('is_admin');
Route::get('/logout_admin', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin_profile/{id}', [AdminController::class, 'getAdminProfile'])->name('admin.profile');
Route::post('/admin_update/{id}', [AdminController::class, 'updateAdminProfile'])->name('admin.profileUpdate');

///// Client Routes /////
Route::get('/client_create', [ClientController::class, 'createClient'])->name('createClient');
Route::post('/client_save', [ClientController::class, 'saveClient'])->name('saveClient');
Route::get('/client_list', [ClientController::class, 'clientList'])->name('clientList');
Route::get('/get_client/{id}', [ClientController::class, 'editClient'])->name('getClientById');
Route::post('/update_client/{id}', [ClientController::class, 'updateClient'])->name('updateClient');
Route::delete('/client/{id}', [ClientController::class, 'deleteClient'])->name('deleteClient');

///// City Routes /////
Route::get('/get_state/{cityName}', [ClientController::class, 'getState'])->name('getStateById');
Route::get('/search_city', [ClientController::class, 'searchCity'])->name('searchCity');
Route::get('/search-client', [ClientController::class, 'searchClient'])->name('searchClient');
Route::get('/search/firmname', [ClientController::class, 'searchFirmName'])->name('searchFirmName');

///// Product Routes /////
Route::get('/product_create', [ProductController::class, 'createProduct'])->name('createProduct');
Route::post('/product_save', [ProductController::class, 'saveProduct'])->name('saveProduct');
Route::get('/product_list', [ProductController::class, 'productList'])->name('productList');
Route::get('/get_product/{id}', [ProductController::class, 'editProduct'])->name('getProductByIds');
Route::post('/update_product/{id}', [ProductController::class, 'updateProduct'])->name('updateProduct');
Route::delete('/product/{id}', [ProductController::class, 'deleteProduct'])->name('deleteProduct');

/////get product price Json return data /////
Route::get('/get_productJson/{id}', [ProductController::class, 'getProduct'])->name('getProductById');

///// Invoice Routes /////
Route::get('/invoice_create', [InvoiceController::class, 'createInvoice'])->name('createInvoice');
Route::post('/invoice_save', [InvoiceController::class, 'saveInvoice'])->name('saveInvoice');
Route::post('/addProductInInvoice', [InvoiceController::class, 'addProductInInvoice'])->name('addProductInInvoice');
Route::get('/invoice_list', [InvoiceController::class, 'invoiceList'])->name('invoiceList');
Route::get('/get_invoice/{id}', [InvoiceController::class, 'getInvoiceById'])->name('getInvoiceById');
Route::match(['POST', 'PUT'], '/update_invoice/{id}', [InvoiceController::class, 'updateInvoice'])->name('updateInvoice');
Route::delete('/invoice/{id}', [InvoiceController::class, 'deleteInvoice'])->name('deleteInvoice');

///// get city name find state name /////
Route::get('/get_city/{stateName}', [InvoiceController::class, 'getState'])->name('getStateById');

///// PDF Routes /////
Route::get('/invoice_pdf/{id}', [PdfController::class, 'invoicePDF'])->name('invoicePDF');
Route::get('/invoice_pdf/{id}/duplicate', [PdfController::class, 'invoicePDF'])->name('duplicateInvoice');
Route::get('/invoice_without_tax/{id}', [PdfController::class, 'invoicePDF'])->name('withoutTaxInvoice');
// Route::get('/delivery_challan/{id}', [PdfController::class, 'dehliveryChallanInvoice'])->name('dehliveryChallanInvoice');
Route::get('/delivery_challan/{id}/{display?}', [PdfController::class, 'dehliveryChallanInvoice'])
    ->name('dehliveryChallanInvoice');



///// Invoice Product Routes /////
Route::get('/create_invoiceProduct/{id}', [InvoiceProductController::class, 'createInvoiceProduct'])->name('createInvoiceProduct');
Route::post('/invoiceProduct_save', [InvoiceProductController::class, 'saveInvoiceProduct'])->name('saveInvoiceProduct');
Route::get('/get_invoiceProduct/{id}', [InvoiceProductController::class, 'getInvoiceProductById'])->name('getInvoiceProductById');

///// Payment History Routes /////
Route::get('/create_payment', [PaymentHistoryController::class, 'createPayment'])->name('createPayment');
Route::get('/search_clients', [PaymentHistoryController::class, 'searchClients'])->name('searchClients');
Route::post('/payment_save', [PaymentHistoryController::class, 'savePayment'])->name('savePayment');
Route::get('/payment_list', [PaymentHistoryController::class, 'paymentList'])->name('paymentList');
Route::get('/payment_details/{id}', [PaymentHistoryController::class, 'paymentDetails'])->name('paymentDetails');

///// Client Reamining Amount Json return data /////
Route::get('/get_remaining_amount/{id}', [PaymentHistoryController::class, 'getClientRemainingAmount'])->name('getRemainingAmount');

});
