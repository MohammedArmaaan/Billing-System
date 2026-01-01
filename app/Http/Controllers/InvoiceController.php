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
        // 1. Calculate Next GST Invoice Number
        $lastGst = InvoiceInfo::max('gst_invoice_no');
        $newGstInvoiceNo = $lastGst ? $lastGst + 1 : 1;

        // 2. Calculate Next Simple Invoice Number
        $lastSimple = InvoiceInfo::max('invoice_no');
        $newSimpleInvoiceNo = $lastSimple ? $lastSimple + 1 : 1;
        $lastInvoice = InvoiceInfo::orderBy('id', 'desc')->first();
        $newDcNumber = $lastInvoice ? $lastInvoice->gst_invoice_no + 1 : 1;

        return view('Invoice.add_invoice', compact(
            'cities',
            'states',
            'client_data',
            'product_data',
            'newDcNumber',
            'newGstInvoiceNo',
            'newSimpleInvoiceNo'
        ));
    }


    public function saveInvoice(Request $request)
    {
        if ($request->before_Tax_Amount === "" || $request->before_Tax_Amount === null) {
            $request->merge(['before_Tax_Amount' => null]);
        }
        if ($request->after_Tax_Amount === "" || $request->after_Tax_Amount === null) {
            $request->merge(['after_Tax_Amount' => null]);
        }

        if ($request->tax_invoice !== 'on') {
            $request->merge(['dc_number' => null]);
        }

        try {
            $validatedData = $request->validate([
                'client_id' => 'required|integer|exists:client_infos,id',
                'invoice_date' => 'required|date',
                'knitting' => 'required|string',
                'marking' => 'required|string',
                'quality' => 'required|string',

                'tax_invoice' => 'nullable|string',
                'dc_number' => 'nullable|numeric|unique:invoice_infos,dc_number',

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
                'daimeter1' => 'nullable|string',
                'daimeter2' => 'nullable|string',
                'quantity1' => 'nullable|string',
                'quantity2' => 'nullable|string',

                'before_Tax_Amount' => 'nullable',
                'after_Tax_Amount' => 'nullable',

                'product_name' => 'required|array',
                'product_name.*' => 'required|string',
                'total_roll' => 'required|numeric',
                'total_weight' => 'required|numeric',
                'roll' => 'required|array',
                'roll.*' => 'required|numeric',
                'price' => 'required|array',
                'price.*' => 'required|numeric',
                'weight' => 'required|array',
                'weight.*' => 'required|numeric',
                'total_amount' => 'required|array',
                'total_amount.*' => 'required|numeric',

                'discount_rate' => 'nullable|numeric|min:0|max:100',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->with('error', $e->validator->errors()->first())->withInput();
        }

        try {
            DB::transaction(function () use ($validatedData, $request) {

                $invoice = new InvoiceInfo();

                $invoice->tax_invoice = ($request->tax_invoice === 'on') ? 1 : 0;

                $invoice->client_id = $validatedData['client_id'];
                $invoice->invoice_date = $validatedData['invoice_date'];
                $invoice->knitting = $validatedData['knitting'];
                $invoice->marking = $validatedData['marking'];
                $invoice->quality = $validatedData['quality'];
                $invoice->notes = $validatedData['notes'] ?? null;

                if ($invoice->tax_invoice == 1) {
                    $invoice->dc_number = $validatedData['dc_number'];
                } else {
                    $invoice->dc_number = null;
                }

                $invoice->diameter_name1 = $validatedData['diameter_name1'] ?? '';
                $invoice->diameter_name2 = $validatedData['diameter_name2'] ?? '';
                $invoice->daimeter1 = $validatedData['daimeter1'] ?? '';
                $invoice->daimeter2 = $validatedData['daimeter2'] ?? '';
                $invoice->quantity1 = $validatedData['quantity1'] ?? null;
                $invoice->quantity2 = $validatedData['quantity2'] ?? null;

                if ($validatedData['address_type'] == 'true') {
                    $invoice->address_type = 1;
                    $invoice->shipping_name = $validatedData['shipping_name'];
                    $invoice->shipping_address = $validatedData['shipping_address'];
                    $invoice->shipping_city_name = $validatedData['shipping_city_name'];
                    $invoice->shipping_city_state = $validatedData['shipping_city_state'];
                    $invoice->shipping_gstNo = $validatedData['shipping_gstNo'];
                    $invoice->shipping_phoneNumber = $validatedData['shipping_phoneNumber'];
                } else {
                    $invoice->address_type = 0;
                }

                if ($request->options === 'comp') {
                    $invoice->comp = 1;
                    $invoice->cal = 0;
                } elseif ($request->options === 'cal') {
                    $invoice->comp = 0;
                    $invoice->cal = 1;
                }
                $invoice->comp_cal_cm = $request->comp_cal_cm ?? 0;

                $beforeTaxTotal = array_sum($validatedData['total_amount']);
                $discountRate = $validatedData['discount_rate'] ?? 0;
                $discountAmount = ($beforeTaxTotal * $discountRate) / 100;
                $afterDiscount = $beforeTaxTotal - $discountAmount;
                $roundedBeforeDiscount = round((double)$beforeTaxTotal, 3);
                $roundedBeforeTax = round((double)$afterDiscount, 3);   // 3 decimal rounding
                $invoice->before_Tax_Amount = $afterDiscount;
                $invoice->discount_rate = $discountRate;
                $invoice->before_discount = $beforeTaxTotal;   // ✅ STORE BEFORE DISCOUNT


                $client = client_info::find($validatedData['client_id']);
                $stateToCheck = $invoice->address_type == 1
                    ? strtolower($invoice->shipping_city_state)
                    : strtolower($client->client_state);

                $invoice->cgst = 0;
                $invoice->sgst = 0;
                $invoice->igst = 0;

                $exactFinalAmount = 0;

                if ($invoice->tax_invoice == 1) {
                    if ($stateToCheck === 'gujarat') {
                        $invoice->cgst = $afterDiscount * 0.025;
                        $invoice->sgst = $afterDiscount * 0.025;
                        $exactFinalAmount = $afterDiscount + $invoice->cgst + $invoice->sgst;
                    } else {
                        $invoice->igst = $afterDiscount * 0.05;
                        $exactFinalAmount = $afterDiscount + $invoice->igst;
                    }
                } else {
                    $exactFinalAmount = $afterDiscount;
                }

                // ✅ FINAL ROUNDING (ACCOUNTING STANDARD)

                // 1. Exact value ko bilkul touch mat karo
                $exactFinalAmount = (float) $exactFinalAmount;   // ✅ Force clean float

                $roundedTotal   = round($exactFinalAmount, 0, PHP_ROUND_HALF_UP);  // ✅ Always integer
                $roundOffAmount = $roundedTotal - $exactFinalAmount;

                
                // 3. Store values
                $invoice->after_Tax_Amount = $roundedTotal;   // Final bill
                $invoice->round_off = $roundOffAmount;        // +/- difference

                
                $invoice->total_roll = $validatedData['total_roll'];
                $invoice->total_weight = $validatedData['total_weight'];
                // $invoice->total_roll = array_sum($validatedData['roll']);
                // $invoice->total_weight = array_sum($validatedData['weight']);

                if ($invoice->tax_invoice == 1) {
                    $lastGst = InvoiceInfo::max('gst_invoice_no');
                    $invoice->gst_invoice_no = $lastGst ? $lastGst + 1 : 1;
                    $invoice->invoice_no = null;
                } else {
                    $lastInv = InvoiceInfo::max('invoice_no');
                    $invoice->invoice_no = $lastInv ? $lastInv + 1 : 1;
                    $invoice->gst_invoice_no = null;
                }

                $invoice->save();

                $products = [];
                foreach ($validatedData['product_name'] as $i => $name) {
                    $products[] = [
                        'invoice_id' => $invoice->id,
                        'product_name' => $name,
                        'roll' => $validatedData['roll'][$i],
                        'price' => $validatedData['price'][$i],
                        'weight' => $validatedData['weight'][$i],
                        'total_amount' => $validatedData['total_amount'][$i],
                        'custom_rate' => isset($request->custom_rate[$i]) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                InvoiceProduct::insert($products);

                if ($invoice->tax_invoice == 1) {
                    $this->saveOrUpdateHistory($invoice, false, 0);
                }
            });

            return redirect()->route('invoiceList')->with('success', 'Invoice saved successfully!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function addProductInInvoice(Request $request)
{
    try {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'product_amount' => 'required|numeric|min:0',
            'product_description' => 'nullable|string', // Assuming these can be nullable
            'hsn_code' => 'nullable|string',
        ]);

        $product = ProductInfo::create([
            'product_name' => $request->product_name,
            'product_description' => $request->product_description,
            'hsn_code' => $request->hsn_code,
            'product_amount' => $request->product_amount,
        ]);

        // ✅ IMPORTANT: Return JSON response for AJAX success
        return response()->json([
            'success' => true,
            'message' => 'Product added successfully!',
            'product' => $product
        ]);
        
    } catch (\Throwable $e) {
        \Log::error('Add Product Error: ' . $e->getMessage());
        
        // ✅ IMPORTANT: Return JSON response for AJAX error/failure
        return response()->json([
            'success' => false,
            'message' => 'Error: Product could not be saved due to a server error. ' . $e->getMessage()
        ], 500); // 500 status code for server error is good practice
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
        $client_data = client_info::all();
        $product_data = ProductInfo::all();
        $invoice_data = InvoiceInfo::where('id', $id)->get();

        // GET NEW GST/DC NUMBER ONLY FOR TAX INVOICE

        $lastTaxInvoice = InvoiceInfo::orderBy('gst_invoice_no', 'desc')->first();
        $newDcNumber = $lastTaxInvoice ? $lastTaxInvoice->gst_invoice_no + 1 : 1;

        $dcNumber = ($invoice->gst_invoice_no != null && $invoice->gst_invoice_no != 0)
            ? $invoice->gst_invoice_no
            : $newDcNumber;

        return view('Invoice.edit_invoice', compact(
            'invoice',
            'client_data',
            'product_data',
            'invoice_product',
            'cities',
            'states',
            'dcNumber',
            'newDcNumber'
        ));
    }

    // public function updateInvoice(Request $request, $id)
    // {
    //     // LIVE SERVER FIX — Avoid numeric validation failure
    //     if ($request->before_Tax_Amount === "" || $request->before_Tax_Amount === null) {
    //         $request->merge(['before_Tax_Amount' => null]);
    //     }
    //     if ($request->after_Tax_Amount === "" || $request->after_Tax_Amount === null) {
    //         $request->merge(['after_Tax_Amount' => null]);
    //     }

    //     // LIVE SERVER FIX — dc_number must be null when tax_invoice OFF
    //     if ($request->tax_invoice !== 'on') {
    //         $request->merge(['dc_number' => null]);
    //     }

    //     // MAIN VALIDATION
    //     try {
    //         $validatedData = $request->validate([
    //             'client_id' => 'required|integer|exists:client_infos,id',
    //             'invoice_date' => 'required|date',
    //             'knitting' => 'required|string',
    //             'marking' => 'required|string',
    //             'quality' => 'required|string',

    //             'tax_invoice' => 'nullable|string',
    //             'dc_number' => 'nullable|numeric|unique:invoice_infos,dc_number,' . $id,

    //             'notes' => 'nullable|string',
    //             'address_type' => 'required',
    //             'shipping_name' => 'nullable|string',
    //             'shipping_address' => 'nullable|string',
    //             'shipping_city_name' => 'nullable|string',
    //             'shipping_city_state' => 'nullable|string',
    //             'shipping_gstNo' => 'nullable|string',
    //             'shipping_phoneNumber' => 'nullable|string',

    //             'diameter_name1' => 'nullable|string',
    //             'diameter_name2' => 'nullable|string',
    //             'daimeter1' => 'nullable|string',
    //             'daimeter2' => 'nullable|string',
    //             'quantity1' => 'nullable|string',
    //             'quantity2' => 'nullable|string',

    //             'before_Tax_Amount' => 'nullable',
    //             'after_Tax_Amount' => 'nullable',

    //             'product_name' => 'required|array',
    //             'product_name.*' => 'required|string',
    //             'total_roll' => 'required|numeric',
    //             'total_weight' => 'required|numeric',
    //             'roll' => 'required|array',
    //             'roll.*' => 'required|numeric',
    //             'price' => 'required|array',
    //             'price.*' => 'required|numeric',
    //             'weight' => 'required|array',
    //             'weight.*' => 'required|numeric',
    //             'total_amount' => 'required|array',
    //             'total_amount.*' => 'required|numeric',

    //             'discount_rate' => 'nullable|numeric|min:0|max:100',
    //         ]);
    //     } catch (\Illuminate\Validation\ValidationException $e) {
    //         return back()->with('error', $e->validator->errors()->first())->withInput();
    //     }

    //     try {
    //         DB::transaction(function () use ($validatedData, $request, $id) {

    //             $invoice = InvoiceInfo::findOrFail($id);

    //             // TAX CHECKBOX
    //             $invoice->tax_invoice = ($request->tax_invoice === 'on') ? 1 : 0;

    //             // BASIC FIELDS
    //             $invoice->client_id = $validatedData['client_id'];
    //             $invoice->invoice_date = $validatedData['invoice_date'];
    //             $invoice->knitting = $validatedData['knitting'];
    //             $invoice->marking = $validatedData['marking'];
    //             $invoice->quality = $validatedData['quality'];
    //             $invoice->notes = $validatedData['notes'] ?? null;

    //             // DC NUMBER HANDLING
    //             if ($invoice->tax_invoice == 1) {
    //                 $invoice->dc_number = $validatedData['dc_number'];
    //             } else {
    //                 $invoice->dc_number = null;
    //             }

    //             // DIAMETERS
    //             $invoice->diameter_name1 = $validatedData['diameter_name1'] ?? '';
    //             $invoice->diameter_name2 = $validatedData['diameter_name2'] ?? '';
    //             $invoice->daimeter1 = $validatedData['daimeter1'] ?? '';
    //             $invoice->daimeter2 = $validatedData['daimeter2'] ?? '';
    //             $invoice->quantity1 = $validatedData['quantity1'] ?? null;
    //             $invoice->quantity2 = $validatedData['quantity2'] ?? null;

    //             // ADDRESS TYPE
    //             if ($validatedData['address_type'] == 'true') {
    //                 $invoice->address_type = 1;
    //                 $invoice->shipping_name = $validatedData['shipping_name'];
    //                 $invoice->shipping_address = $validatedData['shipping_address'];
    //                 $invoice->shipping_city_name = $validatedData['shipping_city_name'];
    //                 $invoice->shipping_city_state = $validatedData['shipping_city_state'];
    //                 $invoice->shipping_gstNo = $validatedData['shipping_gstNo'];
    //                 $invoice->shipping_phoneNumber = $validatedData['shipping_phoneNumber'];
    //             } else {
    //                 $invoice->address_type = 0;
    //                 $invoice->shipping_name = null;
    //                 $invoice->shipping_address = null;
    //                 $invoice->shipping_city_name = null;
    //                 $invoice->shipping_city_state = null;
    //                 $invoice->shipping_gstNo = null;
    //                 $invoice->shipping_phoneNumber = null;
    //             }

    //             // COMPACT / CALENDAR
    //             if ($request->options === 'comp') {
    //                 $invoice->comp = 1;
    //                 $invoice->cal = 0;
    //             } elseif ($request->options === 'cal') {
    //                 $invoice->comp = 0;
    //                 $invoice->cal = 1;
    //             } else {
    //                 $invoice->comp = 0;
    //                 $invoice->cal = 0;
    //             }
    //             $invoice->comp_cal_cm = $request->comp_cal_cm ?? 0;

    //             // TOTAL BEFORE TAX (REAL CALCULATION)
    //             $beforeTaxTotal = array_sum($validatedData['total_amount']);
    //             $discountRate = $validatedData['discount_rate'] ?? 0;
    //             $discountAmount = ($beforeTaxTotal * $discountRate) / 100;
    //             $afterDiscount = $beforeTaxTotal - $discountAmount;

    //             $invoice->before_Tax_Amount = $afterDiscount;
    //             $invoice->discount_rate = $discountRate;

    //             // TAX CALCULATION
    //             $client = client_info::find($validatedData['client_id']);
    //             $stateToCheck = $invoice->address_type == 1
    //                 ? strtolower($invoice->shipping_city_state)
    //                 : strtolower($client->client_state);

    //             $invoice->cgst = 0;
    //             $invoice->sgst = 0;
    //             $invoice->igst = 0;

    //             if ($invoice->tax_invoice == 1) {
    //                 if ($stateToCheck === 'gujarat') {
    //                     $invoice->cgst = $afterDiscount * 0.025;
    //                     $invoice->sgst = $afterDiscount * 0.025;
    //                     $invoice->after_Tax_Amount = $afterDiscount + $invoice->cgst + $invoice->sgst;
    //                 } else {
    //                     $invoice->igst = $afterDiscount * 0.05;
    //                     $invoice->after_Tax_Amount = $afterDiscount + $invoice->igst;
    //                 }
    //             } else {
    //                 $invoice->after_Tax_Amount = $afterDiscount;
    //             }

    //             // TOTAL ROLL / WEIGHT
    //             $invoice->total_roll = array_sum($validatedData['roll']);
    //             $invoice->total_weight = array_sum($validatedData['weight']);

    //             // INVOICE NUMBER LOGIC (same as save)
    //             if ($invoice->tax_invoice == 1) {
    //                 if (!$invoice->gst_invoice_no) {
    //                     $invoice->gst_invoice_no = InvoiceInfo::max('gst_invoice_no') + 1;
    //                 }
    //                 $invoice->invoice_no = null;
    //             } else {
    //                 if (!$invoice->invoice_no) {
    //                     $invoice->invoice_no = InvoiceInfo::max('invoice_no') + 1;
    //                 }
    //                 $invoice->gst_invoice_no = null;
    //             }

    //             $invoice->save();

    //             // UPDATE PRODUCTS
    //             InvoiceProduct::where('invoice_id', $invoice->id)->delete();

    //             $products = [];
    //             foreach ($validatedData['product_name'] as $i => $name) {
    //                 $products[] = [
    //                     'invoice_id' => $invoice->id,
    //                     'product_name' => $name,
    //                     'roll' => $validatedData['roll'][$i],
    //                     'price' => $validatedData['price'][$i],
    //                     'weight' => $validatedData['weight'][$i],
    //                     'total_amount' => $validatedData['total_amount'][$i],
    //                     'custom_rate' => isset($request->custom_rate[$i]) ? 1 : 0,
    //                     'created_at' => now(),
    //                     'updated_at' => now(),
    //                 ];
    //             }
    //             InvoiceProduct::insert($products);

    //             // PAYMENT HISTORY UPDATE
    //             if ($invoice->tax_invoice == 1) {
    //                 $this->saveOrUpdateHistory($invoice, true, 0);
    //             }
    //         });


    //         return redirect()->route('invoiceList')->with('success', 'Invoice updated successfully!');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return back()->with('error', 'Update failed: ' . $e->getMessage())->withInput();
    //     }
    // }

    public function updateInvoice(Request $request, $id)
    {
        if ($request->before_Tax_Amount === "" || $request->before_Tax_Amount === null) {
            $request->merge(['before_Tax_Amount' => null]);
        }
        if ($request->after_Tax_Amount === "" || $request->after_Tax_Amount === null) {
            $request->merge(['after_Tax_Amount' => null]);
        }

        if ($request->tax_invoice !== 'on') {
            $request->merge(['dc_number' => null]);
        }

        try {
            $validatedData = $request->validate([
                'client_id' => 'required|integer|exists:client_infos,id',
                'invoice_date' => 'required|date',
                'knitting' => 'required|string',
                'marking' => 'required|string',
                'quality' => 'required|string',

                'tax_invoice' => 'nullable|string',
                'dc_number' => 'nullable|numeric|unique:invoice_infos,dc_number,' . $id,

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
                'daimeter1' => 'nullable|string',
                'daimeter2' => 'nullable|string',
                'quantity1' => 'nullable|string',
                'quantity2' => 'nullable|string',

                'product_name' => 'required|array',
                'product_name.*' => 'required|string',
                'roll' => 'required|array',
                'roll.*' => 'required|numeric',
                'price' => 'required|array',
                'price.*' => 'required|numeric',
                'weight' => 'required|array',
                'weight.*' => 'required|numeric',
                'total_amount' => 'required|array',
                'total_amount.*' => 'required|numeric',

                'total_roll' => 'required|numeric',
                'total_weight' => 'required|numeric',
                'discount_rate' => 'nullable|numeric|min:0|max:100',
            ]);
            // dd($validatedData); 
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->with('error', $e->validator->errors()->first())->withInput();
        }

        try {
            DB::transaction(function () use ($validatedData, $request, $id) {

                $invoice = InvoiceInfo::findOrFail($id);

                $invoice->tax_invoice = ($request->tax_invoice === 'on') ? 1 : 0;

                $invoice->client_id = $validatedData['client_id'];
                $invoice->invoice_date = $validatedData['invoice_date'];
                $invoice->knitting = $validatedData['knitting'];
                $invoice->marking = $validatedData['marking'];
                $invoice->quality = $validatedData['quality'];
                $invoice->notes = $validatedData['notes'] ?? null;

                if ($invoice->tax_invoice == 1) {
                    $invoice->dc_number = $validatedData['dc_number'];
                } else {
                    $invoice->dc_number = null;
                }

                $invoice->diameter_name1 = $validatedData['diameter_name1'] ?? '';
                $invoice->diameter_name2 = $validatedData['diameter_name2'] ?? '';
                $invoice->daimeter1 = $validatedData['daimeter1'] ?? '';
                $invoice->daimeter2 = $validatedData['daimeter2'] ?? '';
                $invoice->quantity1 = $validatedData['quantity1'] ?? null;
                $invoice->quantity2 = $validatedData['quantity2'] ?? null;

                if ($validatedData['address_type'] == 'true') {
                    $invoice->address_type = 1;
                    $invoice->shipping_name = $validatedData['shipping_name'];
                    $invoice->shipping_address = $validatedData['shipping_address'];
                    $invoice->shipping_city_name = $validatedData['shipping_city_name'];
                    $invoice->shipping_city_state = $validatedData['shipping_city_state'];
                    $invoice->shipping_gstNo = $validatedData['shipping_gstNo'];
                    $invoice->shipping_phoneNumber = $validatedData['shipping_phoneNumber'];
                } else {
                    $invoice->address_type = 0;
                    $invoice->shipping_name = null;
                    $invoice->shipping_address = null;
                    $invoice->shipping_city_name = null;
                    $invoice->shipping_city_state = null;
                    $invoice->shipping_gstNo = null;
                    $invoice->shipping_phoneNumber = null;
                }

                if ($request->options === 'comp') {
                    $invoice->comp = 1;
                    $invoice->cal = 0;
                } elseif ($request->options === 'cal') {
                    $invoice->comp = 0;
                    $invoice->cal = 1;
                } else {
                    $invoice->comp = 0;
                    $invoice->cal = 0;
                }
                $invoice->comp_cal_cm = $request->comp_cal_cm ?? 0;

                $beforeTaxTotal = array_sum($validatedData['total_amount']);
                $discountRate = $validatedData['discount_rate'] ?? 0;
                $discountAmount = ($beforeTaxTotal * $discountRate) / 100;
                $afterDiscount = $beforeTaxTotal - $discountAmount;
                $roundedBeforeDiscount = round((double)$beforeTaxTotal, 3);
                
                
                $invoice->before_discount = $beforeTaxTotal;   // ✅ STORE BEFORE DISCOUNT
                $invoice->before_Tax_Amount = $afterDiscount;
                $invoice->discount_rate = $discountRate;

                $client = client_info::find($validatedData['client_id']);
                $stateToCheck = $invoice->address_type == 1
                    ? strtolower($invoice->shipping_city_state)
                    : strtolower($client->client_state);

                $invoice->cgst = 0;
                $invoice->sgst = 0;
                $invoice->igst = 0;

                $exactFinalAmount = 0;

                if ($invoice->tax_invoice == 1) {
                    if ($stateToCheck === 'gujarat') {
                        $invoice->cgst = $afterDiscount * 0.025;
                        $invoice->sgst = $afterDiscount * 0.025;
                        $exactFinalAmount = $afterDiscount + $invoice->cgst + $invoice->sgst;
                    } else {
                        $invoice->igst = $afterDiscount * 0.05;
                        $exactFinalAmount = $afterDiscount + $invoice->igst;
                    }
                } else {
                    $exactFinalAmount = $afterDiscount;
                }

                // ⭐ Round Off Fix
                $exactFinalAmount = (float) $exactFinalAmount;   // ✅ Force clean float

                $roundedTotal   = round($exactFinalAmount, 0, PHP_ROUND_HALF_UP);  // ✅ Always integer
                $roundOffAmount = $roundedTotal - $exactFinalAmount;
                
                
                $invoice->after_Tax_Amount = $roundedTotal;
                $invoice->round_off = $roundOffAmount;



                // $invoice->total_roll = array_sum($validatedData['roll']);
                $invoice->total_roll = $validatedData['total_roll'];
                $invoice->total_weight = $validatedData['total_weight'];

                // $invoice->total_weight = array_sum($validatedData['weight']);

                if ($invoice->tax_invoice == 1) {
                    if (!$invoice->gst_invoice_no) {
                        $invoice->gst_invoice_no = InvoiceInfo::max('gst_invoice_no') + 1;
                    }
                    $invoice->invoice_no = null;
                } else {
                    if (!$invoice->invoice_no) {
                        $invoice->invoice_no = InvoiceInfo::max('invoice_no') + 1;
                    }
                    $invoice->gst_invoice_no = null;
                }

                $invoice->save();

                InvoiceProduct::where('invoice_id', $invoice->id)->delete();

                $products = [];
                foreach ($validatedData['product_name'] as $i => $name) {
                    $products[] = [
                        'invoice_id' => $invoice->id,
                        'product_name' => $name,
                        'roll' => $validatedData['roll'][$i],
                        'price' => $validatedData['price'][$i],
                        'weight' => $validatedData['weight'][$i],
                        'total_amount' => $validatedData['total_amount'][$i],
                        'custom_rate' => isset($request->custom_rate[$i]) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                InvoiceProduct::insert($products);

                if ($invoice->tax_invoice == 1) {
                    $this->saveOrUpdateHistory($invoice, true, 0);
                }
            });

            return redirect()->route('invoiceList')->with('success', 'Invoice updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Update failed: ' . $e->getMessage())->withInput();
        }
    }

    public function deleteInvoice($id)
    {
        $client = InvoiceInfo::find($id);
        $client->delete();
        return redirect()->route('invoiceList')->with('success', 'Invoice deleted successfully!');
    }
    public function dehliveryChallanInvoice($id, $display = null)
{
    $invoice_data = InvoiceInfo::with('client')->findOrFail($id);

    // Optional safety
    if ($invoice_data->tax_invoice != 1) {
        return redirect()->back()->with('error', 'Delivery Challan only for Tax Invoice');
    }

    $invoice_products = InvoiceProduct::where('invoice_id', $id)->get();

    $totalRoll = $invoice_products->sum('roll');
    $totalWeight = $invoice_products->sum('weight');

    $pdf = Pdf::loadView(
        'Invoice.delivery_challan',
        compact(
            'invoice_data',
            'invoice_products',
            'totalRoll',
            'totalWeight'
        )
    )->setPaper('A4', 'portrait');

    // Preview or Download
    if ($display === 'view') {
        return $pdf->stream('Delivery-Challan-'.$invoice_data->dc_number.'.pdf');
    }

    return $pdf->download(
        'Delivery-Challan-'.$invoice_data->dc_number.'.pdf'
    );
}



    public function getState($stateName)
    {
        // Retrieve the state based on the provided city name
        $state = Citie::where('city_name', $stateName)->value('city_state');

        // Return the state as a JSON response
        return response()->json(['state' => $state]);
    }
}