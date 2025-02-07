<?php

namespace App\Http\Controllers;

use App\Models\citie;
use App\Models\client_info;
use App\Models\InvoiceInfo;
use App\Models\InvoiceProduct;
use App\Models\PaymentHistory;
use App\Models\ProductInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use function Laravel\Prompts\alert;

class InvoiceController extends Controller
{
    public function createInvoice()
    {
        $cities = citie::pluck('city_name', 'city_id');
        $states = Citie::pluck('city_state', 'city_id');
        $client_data = client_info::all();
        $product_data = ProductInfo::all();

       // Fetch the latest invoice's dc_number and increment it
        $lastInvoice = InvoiceInfo::orderBy('id', 'desc')->first();
        $newDcNumber = $lastInvoice ? $lastInvoice->id + 1 : 1;

        return view('Invoice.add_invoice', compact('cities', 'states','client_data', 'product_data', 'newDcNumber'));
    }


    // public function saveInvoice(Request $request)
    // {
    //     // Validate the incoming request data
    //     $validatedData = $request->validate([
    //         'client_id' => 'required|integer|exists:client_infos,id',
    //         'knitting' => 'required|string',
    //         'marking' => 'required|string',
    //         'quality' => 'required|string',
    //         'dc_number' => 'required|numeric',
    //         'address_type' => 'required',
    //         'shipping_name' => 'nullable|string',
    //         'shipping_address' => 'nullable|string',
    //         'shipping_city_name' => 'nullable|string',
    //         'shipping_city_state' => 'nullable|string',
    //         'shipping_gstNo' => 'nullable|string',
    //         'shipping_phoneNumber' => 'nullable|string',
    //         'diameter' => 'required|string',
    //         'before_Tax_Amount' => 'nullable|numeric',
    //         'after_Tax_Amount' => 'nullable|numeric',
    //         'tax_invoice' => 'nullable|string|in:on',
    //         'cgst' => 'nullable|numeric',
    //         'sgst' => 'nullable|numeric',
    //         'igst' => 'nullable|numeric',
    //         'product_name' => 'required|array',
    //         'product_name.*' => 'required|string',
    //         'total_roll' => 'required|numeric',
    //         'total_weight' => 'required|numeric',
    //         'roll' => 'required|array',
    //         'roll.*' => 'required|integer',
    //         'price' => 'required|array',
    //         'price.*' => 'required|numeric',
    //         'weight' => 'required|array',
    //         'weight.*' => 'required|numeric',
    //         'total_amount' => 'required|array',
    //         'total_amount.*' => 'required|numeric',

    //     ]);

    //     // dd($validatedData);

    //     try {
    //         DB::transaction(function () use ($validatedData, $request) {
    //             // Create a new instance of the InvoiceInfo model and fill it with validated data
    //             $invoice_data = new InvoiceInfo();
    //             $invoice_data->client_id = $validatedData['client_id'];
    //             $invoice_data->knitting = $validatedData['knitting'];
    //             $invoice_data->marking = $validatedData['marking'];
    //             $invoice_data->quality = $validatedData['quality'];
    //             $invoice_data->dc_number = $validatedData['dc_number'];
    //             $invoice_data->diameter = $validatedData['diameter'];

    //              // Handle address type
    //         if ($validatedData['address_type'] === 'true' ) {
    //             // dd($validatedData['address_type']);
    //             $invoice_data->shipping_name = $validatedData['shipping_name'];
    //             $invoice_data->shipping_address = $validatedData['shipping_address'];
    //             $invoice_data->shipping_city_name = $validatedData['shipping_city_name'];
    //             $invoice_data->shipping_city_state = $validatedData['shipping_city_state'];
    //             $invoice_data->shipping_gstNo = $validatedData['shipping_gstNo'];
    //             $invoice_data->shipping_phoneNumber = $validatedData['shipping_phoneNumber'];
    //             $invoice_data->address_type = '1';
    //             // dd($invoice_data);
    //         }
    //             // else {
    //             //     $client = client_info::find($validatedData['client_id']);
    //             //     if ($client) {
    //             //         $invoice_data->shipping_address = $client->default_address;
    //             //     }
    //             //     $invoice_data->default_address = true;
    //             // }

    //             $invoice_data->invoice_date = now();

    //             // dd($invoice_data);

    //             // Handle tax_invoice and before_Tax_Amount logic
    //             $invoice_data->tax_invoice = $validatedData['tax_invoice'] === 'on' ? 1 : 0;
    //             $invoice_data->before_Tax_Amount = $validatedData['before_Tax_Amount'] ?? 0;
    //             $invoice_data->after_Tax_Amount = $validatedData['after_Tax_Amount'] ?? 0;

    //             // Set other tax fields
    //             $invoice_data->cgst = $validatedData['cgst'] ?? 0;
    //             $invoice_data->sgst = $validatedData['sgst'] ?? 0;
    //             $invoice_data->igst = $validatedData['igst'] ?? 0;

    //             // Save the invoice data to get the invoice ID
    //             $invoice_data->save();

    //              // Retrieve total_roll and total_weight from validated data
    //             $totalRoll = $validatedData['total_roll'];
    //             $totalWeight = $validatedData['total_weight'];

    //             // Save associated products
    //             $products = [];
    //             foreach ($validatedData['product_name'] as $index => $productName) {
    //                 $customRate = (isset($request->custom_rate[$index]) && $request->custom_rate[$index] === 'on') ? 1 : 0;

    //                 $products[] = [
    //                     'invoice_id' => $invoice_data->id,
    //                     'custom_rate' => $customRate,
    //                     'product_name' => $productName,
    //                     'total_roll' => $totalRoll,
    //                     'total_weight' => $totalWeight,
    //                     'roll' => $validatedData['roll'][$index],
    //                     'price' => $validatedData['price'][$index],
    //                     'weight' => $validatedData['weight'][$index],
    //                     'total_amount' => $validatedData['total_amount'][$index],
    //                     'created_at' => now(),
    //                 ];
    //             }

    //             // dd($products[]);

    //             // Use bulk insert to insert all products at once
    //             InvoiceProduct::insert($products);

    //             if ($invoice_data->tax_invoice == 1) {
    //                 $this->saveOrUpdateHistory($invoice_data, false, 0);
    //             }
    //         });

    //         // Redirect back to the create invoice page with a success message
    //         return redirect()->route('invoiceList')->with('success', 'Invoice and products saved successfully.');
    //     } catch (\Exception $e) {
    //         // Handle any exceptions that occur during the transaction
    //         return redirect()->back()->with('error', 'Failed to save invoice and products. ' . $e->getMessage());
    //     }
    // }

//     public function saveInvoice(Request $request)
// {
//     // Fetch the latest invoice's dc_number and increment it
//     $lastInvoice = InvoiceInfo::orderBy('dc_number', 'desc')->first();
//     $newDcNumber = $lastInvoice ? $lastInvoice->dc_number + 1 : 1;

//     // Validate the incoming request data
//     $validatedData = $request->validate([
//         'client_id' => 'required|integer|exists:client_infos,id',
//         'knitting' => 'required|string',
//         'marking' => 'required|string',
//         'quality' => 'required|string',
//         'dc_number' => 'required|numeric|unique:invoice_infos,dc_number', // Ensure uniqueness
//         'address_type' => 'required',
//         'shipping_name' => 'nullable|string',
//         'shipping_address' => 'nullable|string',
//         'shipping_city_name' => 'nullable|string',
//         'shipping_city_state' => 'nullable|string',
//         'shipping_gstNo' => 'nullable|string',
//         'shipping_phoneNumber' => 'nullable|string',
//         'diameter' => 'required|string',
//         'before_Tax_Amount' => 'nullable|numeric',
//         'after_Tax_Amount' => 'nullable|numeric',
//         'tax_invoice' => 'nullable|string|in:on',
//         'cgst' => 'nullable|numeric',
//         'sgst' => 'nullable|numeric',
//         'igst' => 'nullable|numeric',
//         'product_name' => 'required|array',
//         'product_name.*' => 'required|string',
//         'total_roll' => 'required|numeric',
//         'total_weight' => 'required|numeric',
//         'roll' => 'required|array',
//         'roll.*' => 'required|integer',
//         'price' => 'required|array',
//         'price.*' => 'required|numeric',
//         'weight' => 'required|array',
//         'weight.*' => 'required|numeric',
//         'total_amount' => 'required|array',
//         'total_amount.*' => 'required|numeric',
//     ]);

//     try {
//         DB::transaction(function () use ($validatedData, $request, $newDcNumber) {
//             // Create a new instance of the InvoiceInfo model and fill it with validated data
//             $invoice_data = new InvoiceInfo();
//             $invoice_data->client_id = $validatedData['client_id'];
//             $invoice_data->knitting = $validatedData['knitting'];
//             $invoice_data->marking = $validatedData['marking'];
//             $invoice_data->quality = $validatedData['quality'];

//             // If dc_number is not provided by the user, use the auto-incremented one
//             $invoice_data->dc_number = $validatedData['dc_number'] ?? $newDcNumber;

//             $invoice_data->diameter = $validatedData['diameter'];

//             // Handle address type
//             if ($validatedData['address_type'] === 'true') {
//                 $invoice_data->shipping_name = $validatedData['shipping_name'];
//                 $invoice_data->shipping_address = $validatedData['shipping_address'];
//                 $invoice_data->shipping_city_name = $validatedData['shipping_city_name'];
//                 $invoice_data->shipping_city_state = $validatedData['shipping_city_state'];
//                 $invoice_data->shipping_gstNo = $validatedData['shipping_gstNo'];
//                 $invoice_data->shipping_phoneNumber = $validatedData['shipping_phoneNumber'];
//                 $invoice_data->address_type = '1';
//             }

//             $invoice_data->invoice_date = now();

//             // Handle tax_invoice and before/after tax amount logic
//             $invoice_data->tax_invoice = $validatedData['tax_invoice'] === 'on' ? 1 : 0;
//             $invoice_data->before_Tax_Amount = $validatedData['before_Tax_Amount'] ?? 0;
//             $invoice_data->after_Tax_Amount = $validatedData['after_Tax_Amount'] ?? 0;

//             // Set other tax fields
//             $invoice_data->cgst = $validatedData['cgst'] ?? 0;
//             $invoice_data->sgst = $validatedData['sgst'] ?? 0;
//             $invoice_data->igst = $validatedData['igst'] ?? 0;

//             // Save the invoice data to get the invoice ID
//             $invoice_data->save();

//             // Save associated products
//             $totalRoll = array_sum($validatedData['roll']);
//             $totalWeight = array_sum($validatedData['weight']);

//             $products = [];
//             foreach ($validatedData['product_name'] as $index => $productName) {
//                 $customRate = (isset($request->custom_rate[$index]) && $request->custom_rate[$index] === 'on') ? 1 : 0;

//                 $products[] = [
//                     'invoice_id' => $invoice_data->id,
//                     'custom_rate' => $customRate,
//                     'product_name' => $productName,
//                     'total_roll' => $totalRoll,
//                     'total_weight' => $totalWeight,
//                     'roll' => $validatedData['roll'][$index],
//                     'price' => $validatedData['price'][$index],
//                     'weight' => $validatedData['weight'][$index],
//                     'total_amount' => $validatedData['total_amount'][$index],
//                     'created_at' => now(),
//                 ];
//             }

//             // Use bulk insert to insert all products at once
//             InvoiceProduct::insert($products);

//             // Handle invoice history if tax_invoice is true
//             if ($invoice_data->tax_invoice == 1) {
//                 $this->saveOrUpdateHistory($invoice_data, false, 0);
//             }
//         });

//         // Redirect back to the create invoice page with a success message
//         return redirect()->route('invoiceList')->with('success', 'Invoice and products saved successfully.');
//     } catch (\Exception $e) {
//         // Handle any exceptions that occur during the transaction
//         return redirect()->back()->with('error', 'Failed to save invoice and products. ' . $e->getMessage());
//     }
// }

// public function saveInvoice(Request $request)
// {

//     // Validate the incoming request data
//     $validatedData = $request->validate([
//         'client_id' => 'required|integer|exists:client_infos,id',
//         'knitting' => 'required|string',
//         'marking' => 'required|string',
//         'quality' => 'required|string',
//         'dc_number' => 'required|numeric',
//         'address_type' => 'required',
//         'shipping_name' => 'nullable|string',
//         'shipping_address' => 'nullable|string',
//         'shipping_city_name' => 'nullable|string',
//         'shipping_city_state' => 'nullable|string',
//         'shipping_gstNo' => 'nullable|string',
//         'shipping_phoneNumber' => 'nullable|string',
//         'diameter_name1' => 'nullable|string',
//         'diameter_name2' => 'nullable|string',
//         'daimeter1' => 'required|string',
//         'daimeter2' => 'nullable|string',
//         'quantity1' => 'required|string',
//         'quantity2' => 'nullable|string',
//         'before_Tax_Amount' => 'nullable|numeric',
//         'after_Tax_Amount' => 'nullable|numeric',
//         'tax_invoice' => 'nullable|string|in:on',
//         'cgst' => 'nullable|numeric',
//         'sgst' => 'nullable|numeric',
//         'igst' => 'nullable|numeric',
//         'product_name' => 'required|array',
//         'product_name.*' => 'required|string',
//         'total_roll' => 'required|numeric',
//         'total_weight' => 'required|numeric',
//         'roll' => 'required|array',
//         'roll.*' => 'required|integer',
//         'price' => 'required|array',
//         'price.*' => 'required|numeric',
//         'weight' => 'required|array',
//         'weight.*' => 'required|numeric',
//         'total_amount' => 'required|array',
//         'total_amount.*' => 'required|numeric',
//         'comp' => 'nullable|boolean',
//         'cal' => 'nullable|boolean',
//         'comp_cal_cm' => 'nullable|integer',
//     ]);

//     // dd($request->all(),$validatedData);

//     try {
//         DB::transaction(function () use ($validatedData, $request) {
//             // Create a new instance of the InvoiceInfo model and fill it with validated data
//             $invoice_data = new InvoiceInfo();
//             $invoice_data->client_id = $validatedData['client_id'];
//             $invoice_data->knitting = $validatedData['knitting'];
//             $invoice_data->marking = $validatedData['marking'];
//             $invoice_data->quality = $validatedData['quality'];

//             // Store diameter and quantity data
//             $invoice_data->diameter_name1 = $validatedData['diameter_name1'] ?? '';
//             $invoice_data->diameter_name2 = $validatedData['diameter_name2'] ?? '';
//             $invoice_data->daimeter1 = $validatedData['daimeter1']; // Store as is, expected to be comma-separated values
//             $invoice_data->daimeter2 = $validatedData['daimeter2'] ?? ''; // Store as is
//             $invoice_data->quantity1 = $validatedData['quantity1']; // Store as is
//             $invoice_data->quantity2 = $validatedData['quantity2'] ?? ''; // Store as is

//            // Set dc_number to the new auto-incremented id
//            $invoice_data->dc_number = $validatedData['dc_number'];

//             // Handle address type
//             if ($validatedData['address_type'] === 'true') {
//                 $invoice_data->shipping_name = $validatedData['shipping_name'];
//                 $invoice_data->shipping_address = $validatedData['shipping_address'];
//                 $invoice_data->shipping_city_name = $validatedData['shipping_city_name'];
//                 $invoice_data->shipping_city_state = $validatedData['shipping_city_state'];
//                 $invoice_data->shipping_gstNo = $validatedData['shipping_gstNo'];
//                 $invoice_data->shipping_phoneNumber = $validatedData['shipping_phoneNumber'];
//                 $invoice_data->address_type = '1';
//             }

//             $invoice_data->invoice_date = now();

//             // Handle tax_invoice and before/after tax amount logic
//             $invoice_data->tax_invoice = $validatedData['tax_invoice'] === 'on' ? 1 : 0;
//             $invoice_data->before_Tax_Amount = $validatedData['before_Tax_Amount'] ?? 0;
//             $invoice_data->after_Tax_Amount = $validatedData['after_Tax_Amount'] ?? 0;

//             // Set other tax fields
//             $invoice_data->cgst = $validatedData['cgst'] ?? 0;
//             $invoice_data->sgst = $validatedData['sgst'] ?? 0;
//             $invoice_data->igst = $validatedData['igst'] ?? 0;

//             // Set comp, cal, and comp_cal_cm values
//             $invoice_data->comp = $validatedData['comp'] ?? false;
//             $invoice_data->cal = $validatedData['cal'] ?? false;
//             $invoice_data->comp_cal_cm = $validatedData['comp_cal_cm'] ?? 0;

//             // Save associated products
//             $totalRoll = array_sum($validatedData['total_roll']);
//             $invoice_data->total_roll = $totalRoll;
//             $totalWeight = array_sum($validatedData['weight']);
//             $invoice_data->total_weight = $totalWeight;

//             dd($invoice_data);
//             $invoice_data->save();

//             $products = [];
//             foreach ($validatedData['product_name'] as $index => $productName) {
//                 $customRate = (isset($request->custom_rate[$index]) && $request->custom_rate[$index] === 'on') ? 1 : 0;

//                 $products[] = [
//                     'invoice_id' => $invoice_data->id, // Use the auto-generated id
//                     'custom_rate' => $customRate,
//                     'product_name' => $productName,
//                     // 'total_roll' => $totalRoll,
//                     // 'total_weight' => $totalWeight,
//                     'roll' => $validatedData['roll'][$index],
//                     'price' => $validatedData['price'][$index],
//                     'weight' => $validatedData['weight'][$index],
//                     'total_amount' => $validatedData['total_amount'][$index],
//                     'created_at' => now(),
//                 ];
//             }

//             // Use bulk insert to insert all products at once
//             InvoiceProduct::insert($products);

//             // Handle invoice history if tax_invoice is true
//             if ($invoice_data->tax_invoice == 1) {
//                 $this->saveOrUpdateHistory($invoice_data, false, 0);
//             }
//         });

//         // Redirect back to the create invoice page with a success message
//         return redirect()->route('invoiceList')->with('success', 'Invoice and products saved successfully.');
//     } catch (\Exception $e) {
//         // Handle any exceptions that occur during the transaction
//         return redirect()->back()->with('error', 'Failed to save invoice and products. ' . $e->getMessage());
//     }
// }

// public function saveInvoice(Request $request)
// {
//     // Validate the incoming request data
//     $validatedData = $request->validate([
//         'client_id' => 'required|integer|exists:client_infos,id',
//         'knitting' => 'required|string',
//         'marking' => 'required|string',
//         'quality' => 'required|string',
//         'dc_number' => 'required|numeric',
//         'notes' => 'nullable|string',
//         'address_type' => 'required',
//         'shipping_name' => 'nullable|string',
//         'shipping_address' => 'nullable|string',
//         'shipping_city_name' => 'nullable|string',
//         'shipping_city_state' => 'nullable|string',
//         'shipping_gstNo' => 'nullable|string',
//         'shipping_phoneNumber' => 'nullable|string',
//         'diameter_name1' => 'nullable|string',
//         'diameter_name2' => 'nullable|string',
//         'daimeter1' => 'required|string',
//         'daimeter2' => 'nullable|string',
//         'quantity1' => 'required|string',
//         'quantity2' => 'nullable|string',
//         'before_Tax_Amount' => 'nullable|numeric',
//         'after_Tax_Amount' => 'nullable|numeric',
//         'tax_invoice' => 'nullable|string|in:on',
//         'cgst' => 'nullable|numeric',
//         'sgst' => 'nullable|numeric',
//         'igst' => 'nullable|numeric',
//         'product_name' => 'required|array',
//         'product_name.*' => 'required|string',
//         'total_roll' => 'required|numeric',
//         'total_weight' => 'required|numeric',
//         'roll' => 'required|array',
//         'roll.*' => 'required|integer',
//         'price' => 'required|array',
//         'price.*' => 'required|numeric',
//         'weight' => 'required|array',
//         'weight.*' => 'required|numeric',
//         'total_amount' => 'required|array',
//         'total_amount.*' => 'required|numeric',
//         'options' => 'required|in:comp,cal',
//         'comp_cal_cm' => 'nullable|integer',
//     ]);

//     try {
//         DB::transaction(function () use ($validatedData, $request) {
//             // Create a new instance of the InvoiceInfo model and fill it with validated data
//             $invoice_data = new InvoiceInfo();
//             $invoice_data->client_id = $validatedData['client_id'];
//             $invoice_data->knitting = $validatedData['knitting'];
//             $invoice_data->marking = $validatedData['marking'];
//             $invoice_data->quality = $validatedData['quality'];

//             // Store diameter and quantity data
//             $invoice_data->diameter_name1 = $validatedData['diameter_name1'] ?? '';
//             $invoice_data->diameter_name2 = $validatedData['diameter_name2'] ?? '';
//             $invoice_data->daimeter1 = $validatedData['daimeter1'];
//             $invoice_data->daimeter2 = $validatedData['daimeter2'] ?? 0;
//             $invoice_data->quantity1 = $validatedData['quantity1'];
//             $invoice_data->quantity2 = $validatedData['quantity2'] ?? NULL;


//             // Set dc_number to the new auto-incremented id
//             $invoice_data->dc_number = $validatedData['dc_number'];
//             $invoice_data->notes = $validatedData['notes'];

//             // Handle address type
//             if ($validatedData['address_type'] === 'true') {
//                 $invoice_data->shipping_name = $validatedData['shipping_name'];
//                 $invoice_data->shipping_address = $validatedData['shipping_address'];
//                 $invoice_data->shipping_city_name = $validatedData['shipping_city_name'];
//                 $invoice_data->shipping_city_state = $validatedData['shipping_city_state'];
//                 $invoice_data->shipping_gstNo = $validatedData['shipping_gstNo'];
//                 $invoice_data->shipping_phoneNumber = $validatedData['shipping_phoneNumber'];
//                 $invoice_data->address_type = '1';
//             }

//             $invoice_data->invoice_date = now();

//             // Handle tax_invoice and before/after tax amount logic
//             $invoice_data->tax_invoice = $validatedData['tax_invoice'] === 'on' ? 1 : 0;
//             $invoice_data->before_Tax_Amount = $validatedData['before_Tax_Amount'] ?? 0;
//             $invoice_data->after_Tax_Amount = $validatedData['after_Tax_Amount'] ?? 0;

//             // Set other tax fields
//             $invoice_data->cgst = $validatedData['cgst'] ?? 0;
//             $invoice_data->sgst = $validatedData['sgst'] ?? 0;
//             $invoice_data->igst = $validatedData['igst'] ?? 0;


//              // Check which option is selected and set the appropriate values
//             if ($request->input('options') === 'comp') { // If either radio is selected
//                 $invoice_data->comp = 1; // Set compact
//                 $invoice_data->cal = 0; // Reset calendar
//             } elseif ($request->input('options') === 'cal') {
//                 $invoice_data->comp = 0; // Reset compact
//                 $invoice_data->cal = 1; // Set calendar
//             }

//              $invoice_data->comp_cal_cm = $validatedData['comp_cal_cm'] ?? 0;

//             // Calculate and set total_roll and total_weight before saving
//             $totalRoll = array_sum($validatedData['roll']);
//             $totalWeight = array_sum($validatedData['weight']);
//             $invoice_data->total_roll = $totalRoll;
//             $invoice_data->total_weight = $totalWeight;

//             // Save the invoice data to get the auto-generated ID
//             $invoice_data->save();

//             // Save associated products
//             $products = [];
//             foreach ($validatedData['product_name'] as $index => $productName) {
//                 $customRate = (isset($request->custom_rate[$index]) && $request->custom_rate[$index] === 'on') ? 1 : 0;

//                 $products[] = [
//                     'invoice_id' => $invoice_data->id, // Use the auto-generated id
//                     'custom_rate' => $customRate,
//                     'product_name' => $productName,
//                     'roll' => $validatedData['roll'][$index],
//                     'price' => $validatedData['price'][$index],
//                     'weight' => $validatedData['weight'][$index],
//                     'total_amount' => $validatedData['total_amount'][$index],
//                     'created_at' => now(),
//                 ];
//             }

//             // Use bulk insert to insert all products at once
//             InvoiceProduct::insert($products);

//             // Handle invoice history if tax_invoice is true
//             if ($invoice_data->tax_invoice == 1) {
//                 $this->saveOrUpdateHistory($invoice_data, false, 0);
//             }
//         });

//         // Redirect back to the create invoice page with a success message
//         return redirect()->route('invoiceList')->with('success', 'Invoice and products saved successfully.');
//     } catch (\Exception $e) {
//         // Handle any exceptions that occur during the transaction
//         return redirect()->back()->with('error', 'Failed to save invoice and products. ' . $e->getMessage());
//     }
// }

public function saveInvoice(Request $request)
{
    // dd($request->all());
    // Validate the incoming request data
    $validatedData = $request->validate([
        'client_id' => 'required|integer|exists:client_infos,id',
        'knitting' => 'required|string',
        'marking' => 'required|string',
        'quality' => 'required|string',
        'dc_number' => 'required|numeric',
        'notes' => 'nullable|string',
        'address_type' => 'required',
        'shipping_name' => 'nullable|string',
        'shipping_address' => 'nullable|string',
        'shipping_city_name' => 'nullable|string',
        'shipping_city_state' => 'nullable|string',
        'shipping_gstNo' => 'nullable|string',
        'shipping_phoneNumber' => 'nullable|string',
        'diameter_name1' => 'nullable|string',
        'diameter_name2' => 'nullable|string',
        'daimeter1' => 'required|string',
        'daimeter2' => 'nullable|string',
        'quantity1' => 'required|string',
        'quantity2' => 'nullable|string',
        'before_Tax_Amount' => 'nullable|numeric',
        'after_Tax_Amount' => 'nullable|numeric',
        // 'tax_invoice' => 'nullable|string|in:on', // Keep as nullable
        'cgst' => 'nullable|numeric',
        'sgst' => 'nullable|numeric',
        'igst' => 'nullable|numeric',
        'product_name' => 'required|array',
        'product_name.*' => 'required|string',
        'total_roll' => 'required|numeric',
        'total_weight' => 'required|numeric',
        'roll' => 'required|array',
        'roll.*' => 'required|integer',
        'price' => 'required|array',
        'price.*' => 'required|numeric',
        'weight' => 'required|array',
        'weight.*' => 'required|numeric',
        'total_amount' => 'required|array',
        'total_amount.*' => 'required|numeric',
        // 'options' => 'required|in:comp,cal',
        // 'comp_cal_cm' => 'nullable|integer',
    ]);

    // dd($validatedData);

    try {
        DB::transaction(function () use ($validatedData, $request) {
            // Create a new instance of the InvoiceInfo model and fill it with validated data
            $invoice_data = new InvoiceInfo();
            $invoice_data->client_id = $validatedData['client_id'];
            $invoice_data->knitting = $validatedData['knitting'];
            $invoice_data->marking = $validatedData['marking'];
            $invoice_data->quality = $validatedData['quality'];

            // Store diameter and quantity data
            $invoice_data->diameter_name1 = $validatedData['diameter_name1'] ?? '';
            $invoice_data->diameter_name2 = $validatedData['diameter_name2'] ?? '';
            $invoice_data->daimeter1 = $validatedData['daimeter1'];
            $invoice_data->daimeter2 = $validatedData['daimeter2'] ?? 0;
            $invoice_data->quantity1 = $validatedData['quantity1'];
            $invoice_data->quantity2 = $validatedData['quantity2'] ?? NULL;

            // Set dc_number to the new auto-incremented id
            $invoice_data->dc_number = $validatedData['dc_number'];
            $invoice_data->notes = $validatedData['notes'];

            // Handle address type
            if ($validatedData['address_type'] === 'true') {
                $invoice_data->shipping_name = $validatedData['shipping_name'];
                $invoice_data->shipping_address = $validatedData['shipping_address'];
                $invoice_data->shipping_city_name = $validatedData['shipping_city_name'];
                $invoice_data->shipping_city_state = $validatedData['shipping_city_state'];
                $invoice_data->shipping_gstNo = $validatedData['shipping_gstNo'];
                $invoice_data->shipping_phoneNumber = $validatedData['shipping_phoneNumber'];
                $invoice_data->address_type = '1';
            }

            $invoice_data->invoice_date = now();

            // Handle tax_invoice and before/after tax amount logic
            $invoice_data->tax_invoice = ($request->input('tax_invoice') === 'on') ? 1 : 0; // This ensures a default of 0
            $invoice_data->before_Tax_Amount = $validatedData['before_Tax_Amount'] ?? 0;
            $invoice_data->after_Tax_Amount = $validatedData['after_Tax_Amount'] ?? 0;

            // Set other tax fields
            $invoice_data->cgst = $validatedData['cgst'] ?? 0;
            $invoice_data->sgst = $validatedData['sgst'] ?? 0;
            $invoice_data->igst = $validatedData['igst'] ?? 0;

            // Check which option is selected and set the appropriate values
            if ($request->input('options') === 'comp') { // If either radio is selected
                $invoice_data->comp = 1; // Set compact
                $invoice_data->cal = 0; // Reset calendar
            } elseif ($request->input('options') === 'cal') {
                $invoice_data->comp = 0; // Reset compact
                $invoice_data->cal = 1; // Set calendar
            }

            $invoice_data->comp_cal_cm = $validatedData['comp_cal_cm'] ?? 0;

            // Calculate and set total_roll and total_weight before saving
            $totalRoll = array_sum($validatedData['roll']);
            $totalWeight = array_sum($validatedData['weight']);
            $invoice_data->total_roll = $totalRoll;
            $invoice_data->total_weight = $totalWeight;

            // Save the invoice data to get the auto-generated ID
            $invoice_data->save();

            // Save associated products
            $products = [];
            foreach ($validatedData['product_name'] as $index => $productName) {
                $customRate = (isset($request->custom_rate[$index]) && $request->custom_rate[$index] === 'on') ? 1 : 0;

                $products[] = [
                    'invoice_id' => $invoice_data->id, // Use the auto-generated id
                    'custom_rate' => $customRate,
                    'product_name' => $productName,
                    'roll' => $validatedData['roll'][$index],
                    'price' => $validatedData['price'][$index],
                    'weight' => $validatedData['weight'][$index],
                    'total_amount' => $validatedData['total_amount'][$index],
                    'created_at' => now(),
                ];
            }

            // Use bulk insert to insert all products at once
            InvoiceProduct::insert($products);

            // Handle invoice history if tax_invoice is true
            if ($invoice_data->tax_invoice == 1) {
                $this->saveOrUpdateHistory($invoice_data, false, 0);
            }
        });

        // Redirect back to the create invoice page with a success message
        return redirect()->route('invoiceList')->with('success', 'Invoice and products saved successfully.');
    } catch (\Exception $e) {
        // Handle any exceptions that occur during the transaction
        return redirect()->back()->with('error', 'Failed to save invoice and products. ' . $e->getMessage());
    }
}


    public function saveOrUpdateHistory($invoice_data, $isFromUpdate, $diffentAmount)
    {
        $latestPaymentHistory = PaymentHistory::where('client_id', $invoice_data->client_id)
            ->orderBy('id', 'desc')
            ->first();

        $payment_history = new PaymentHistory();

        if ($isFromUpdate) {
            if ($latestPaymentHistory) {
                $payment_history->remaining_total_amount = $latestPaymentHistory->remaining_total_amount + $diffentAmount;
                $payment_history->total_payment_amount = $latestPaymentHistory->total_payment_amount;
                $payment_history->description = "Rs " . $diffentAmount . " Amount correct in bill.";
                $payment_history->revies_amount = $diffentAmount;
            } else {
                // Handle the case where no previous payment history is found
                $payment_history->remaining_total_amount = $diffentAmount;
                $payment_history->total_payment_amount = $diffentAmount;
                $payment_history->description = "Rs " . $diffentAmount . " Amount added to bill. No previous records.";
                $payment_history->revies_amount = $diffentAmount;
            }
        } else {
            if ($latestPaymentHistory) {
                $payment_history->remaining_total_amount = $latestPaymentHistory->remaining_total_amount + $invoice_data->after_Tax_Amount;
                $payment_history->total_payment_amount = $latestPaymentHistory->total_payment_amount;
                $payment_history->description = "Rs " . $invoice_data->after_Tax_Amount . " amount. A new bill has been generated.";
            } else {
                $payment_history->remaining_total_amount = $invoice_data->after_Tax_Amount;
                $payment_history->total_payment_amount = $invoice_data->after_Tax_Amount;
                $payment_history->description = "Rs " . $invoice_data->after_Tax_Amount . " amount. A new bill has been generated.";
            }
        }

        $payment_history->client_id = $invoice_data->client_id;
        $payment_history->billing_date = $invoice_data->invoice_date;
        $payment_history->invoice_amount = $invoice_data->after_Tax_Amount;
        $payment_history->created_at = now(); // Fixed this line
        $payment_history->save();
    }

    public function invoiceList()
    {
        $invoice_data = InvoiceInfo::orderBy('id', 'desc')->get();

        // Retrieve client data for each invoice
        $invoice_data->load('client'); // Assuming you have a relationship set up in your InvoiceInfo model

        return view('Invoice.invoice_list', compact('invoice_data'));
    }



    public function getInvoiceById($id)
    {
        $invoice = InvoiceInfo::find($id);

        if (!$invoice) {
            return redirect()->route('invoiceList')->with('error', 'Invoice not found.');
        }

        $cities = citie::pluck('city_name', 'city_id');
        $states = Citie::pluck('city_state', 'city_id');
        $invoice_product = InvoiceProduct::where('invoice_id', $id)->get();
        $client_data = client_info::all(); // Adjusted to correct model name
        $product_data = ProductInfo::all();
        $invoice_data = InvoiceInfo::where('id', $id)->get();

        // dd($invoice_data);

         // Fetch the latest invoice's dc_number and increment it
         $lastInvoice = InvoiceInfo::orderBy('id', 'desc')->first();
         $newDcNumber = $lastInvoice ? $lastInvoice->id + 1 : 1;

        return view('Invoice.edit_invoice', compact('invoice', 'client_data', 'product_data', 'invoice_product','cities', 'states', 'newDcNumber', 'invoice_data'));
    }

    public function updateInvoice(Request $request, $id)
    {
        $validatedData = $request->validate([
            'client_id' => 'required|integer|exists:client_infos,id',
            'knitting' => 'required|string',
            'marking' => 'required|string',
            'quality' => 'required|string',
            'dc_number' => 'required|numeric',
            'notes' => 'nullable|string',
            'address_type' => 'required|boolean', // Change to boolean
            'shipping_name' => 'nullable|string',
            'shipping_address' => 'nullable|string',
            'shipping_city_name' => 'nullable|string',
            'shipping_city_state' => 'nullable|string',
            'shipping_gstNo' => 'nullable|string',
            'shipping_phoneNumber' => 'nullable|string',
            'diameter_name1' => 'nullable|string',
            'diameter_name2' => 'nullable|string',
            'daimeter1' => 'required|string',
            'daimeter2' => 'nullable|string',
            'quantity1' => 'required|string',
            'quantity2' => 'nullable|string',
            'before_Tax_Amount' => 'nullable|numeric',
            'after_Tax_Amount' => 'nullable|numeric',
            'cgst' => 'nullable|numeric',
            'sgst' => 'nullable|numeric',
            'igst' => 'nullable|numeric',
            'product_name' => 'required|array',
            'product_name.*' => 'required|string',
            'total_roll' => 'required|numeric',
            'total_weight' => 'required|numeric',
            'roll' => 'required|array',
            'roll.*' => 'required|integer',
            'price' => 'required|array',
            'price.*' => 'required|numeric',
            'weight' => 'required|array',
            'weight.*' => 'required|numeric',
            'total_amount' => 'required|array',
            'total_amount.*' => 'required|numeric',
        ]);

        // Start a database transaction
        DB::beginTransaction();

        try {
            // Find the invoice to update
            $invoice = InvoiceInfo::find($id);

            if (!$invoice) {
                throw new \Exception('Invoice not found.');
            }

            // Update invoice fields
            $invoice->client_id = $validatedData['client_id'];
            $invoice->knitting = $validatedData['knitting'];
            $invoice->marking = $validatedData['marking'];
            $invoice->quality = $validatedData['quality'];
            $invoice->dc_number = $validatedData['dc_number'];
            $invoice->notes = $validatedData['notes'];
            $invoice->invoice_date = now();
            $invoice->before_Tax_Amount = $validatedData['before_Tax_Amount'] ?? 0;
            $invoice->after_Tax_Amount = $validatedData['after_Tax_Amount'] ?? 0;
            $invoice->cgst = $validatedData['cgst'] ?? 0;
            $invoice->sgst = $validatedData['sgst'] ?? 0;
            $invoice->igst = $validatedData['igst'] ?? 0;

            // Handle shipping address based on address_type
            if ($validatedData['address_type']) {
                $invoice->shipping_name = $validatedData['shipping_name'];
                $invoice->shipping_address = $validatedData['shipping_address'];
                $invoice->shipping_city_name = $validatedData['shipping_city_name'];
                $invoice->shipping_city_state = $validatedData['shipping_city_state'];
                $invoice->shipping_gstNo = $validatedData['shipping_gstNo'];
                $invoice->shipping_phoneNumber = $validatedData['shipping_phoneNumber'];
            } else {
                // If address_type is false, clear the shipping info
                $invoice->shipping_name = null;
                $invoice->shipping_address = null;
                $invoice->shipping_city_name = null;
                $invoice->shipping_city_state = null;
                $invoice->shipping_gstNo = null;
                $invoice->shipping_phoneNumber = null;
            }

            // Set diameters and quantities
            $invoice->diameter_name1 = $validatedData['diameter_name1'] ?? '';
            $invoice->diameter_name2 = $validatedData['diameter_name2'] ?? '';
            $invoice->daimeter1 = $validatedData['daimeter1'];
            $invoice->daimeter2 = $validatedData['daimeter2'] ?? null;
            $invoice->quantity1 = $validatedData['quantity1'];
            $invoice->quantity2 = $validatedData['quantity2'] ?? null;

            // Calculate and set total_roll and total_weight
            $totalRoll = array_sum($validatedData['roll']);
            $totalWeight = array_sum($validatedData['weight']);
            $invoice->total_roll = $totalRoll;
            $invoice->total_weight = $totalWeight;

            // Save the updated invoice
            $invoice->save();

            // Prepare product data for bulk insert
            $products = [];
            foreach ($validatedData['product_name'] as $index => $productName) {
                $customRate = (isset($request->custom_rate[$index]) && $request->custom_rate[$index] === 'on') ? 1 : 0;

                $products[] = [
                    'invoice_id' => $invoice->id,
                    'custom_rate' => $customRate,
                    'product_name' => $productName,
                    'roll' => $validatedData['roll'][$index],
                    'price' => $validatedData['price'][$index],
                    'weight' => $validatedData['weight'][$index],
                    'total_amount' => $validatedData['total_amount'][$index],
                    'created_at' => now(),
                ];
            }

            // Use bulk insert to insert all products at once
            InvoiceProduct::insert($products);

            // Handle invoice history if tax_invoice is true
            if ($invoice->tax_invoice == 1) {
                $this->saveOrUpdateHistory($invoice, false, 0);
            }

            // Commit the transaction
            DB::commit();

            // Redirect back to the create invoice page with a success message
            return redirect()->route('invoiceList')->with('success', 'Invoice and products saved successfully.');
        } catch (\Exception $e) {
            // Roll back the transaction in case of error
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to save invoice and products. ' . $e->getMessage());
        }
    }



    public function getState($stateName)
    {
           // Retrieve the state based on the provided city name
           $state = Citie::where('city_name', $stateName)->value('city_state');

           // Return the state as a JSON response
           return response()->json(['state' => $state]);
    }

}
