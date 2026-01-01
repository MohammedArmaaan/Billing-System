<?php

namespace App\Http\Controllers;

use App\Models\client_info;
use App\Models\InvoiceInfo;
use App\Models\InvoiceProduct;
use App\Models\PaymentHistory;
use App\Models\ProductInfo;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use NumberFormatter;
use Illuminate\Http\Request;
use function Laravel\Prompts\alert;

class PdfController extends Controller
{
    // public function invoicePDF($id)
    // {
    //      // Create an instance of the Dompdf class
    //      $dompdf = new Dompdf();
    //     $totalRoll = 0;
    //     $totalWeight = 0;

    //      // Retrieve invoice data for the specific client
    //      $invoice_data = InvoiceInfo::where('id', $id)->get();
    //     //  dd($invoice_data);

    //     $client_id = $invoice_data->first()->client_id;
    //     // dd($client_id);
    //     $invoice_id = $invoice_data->first()->id;
    //     // dd($invoice_id);

    //      // Retrieve related invoice products for all invoices
    //      $invoice_products = InvoiceProduct::where('invoice_id', $invoice_id)->get();
    //     //  dd($invoice_products);

    //     foreach ($invoice_products as $product) {
    //         $totalRoll += $product->roll;
    //         $totalWeight += $product->weight;
    //     }

    //     $invoice_product_name = $invoice_products->first()->product_name;
    //     // dd($invoice_product_name);

    //      // Retrieve related product data (assuming there's a relationship)
    //      $product_data = ProductInfo::where('product_name', $invoice_product_name)->get();
    //     //  dd($product_data);

    //      // Retrieve payment history data based on the first invoice's client_id
    //      $payment_data = PaymentHistory::where('client_id', $client_id)->get();
    //     //  dd($payment_data);

    //      // Retrieve client data
    //     $client_data = client_info::find( $invoice_data->pluck('client_id'));
    //     // dd($client_data);

    //     $amountInWords = $this->convertNumberToWords($invoice_data->first()->after_Tax_Amount);

    //      // Load HTML content (replace with your own HTML template)
    //      $html = view('Invoice Format.invoice_pdf',compact('client_data', 'invoice_data', 'invoice_products', 'product_data', 'payment_data' ,'totalRoll' , 'totalWeight' ,'amountInWords'))->render();

    //      // Load HTML to Dompdf
    //     $dompdf->loadHtml($html);

    //     // Set paper size (A4)
    //     $dompdf->setPaper('A4', 'portrait');

    //     // Generate PDF using Dompdf via the PDF facade
    //     // $pdf = PDF::loadView('Invoice Format.invoice_pdf', compact('client_data', 'invoice_data', 'invoice_products', 'product_data', 'payment_data'));

    //     // Download the PDF file with the name 'invoice.pdf'
    //     $dompdf->render();

    //     // Output the generated PDF to Browser
    //     return $dompdf->stream('bill.pdf');
    // }

    // public function invoicePDF($id, Request $request)
    // {
    //     // Check if this is a duplicate invoice request (from the query string)
    //     $duplicate = $request->query('duplicate', false); // Default to false if not found

    //     // Create an instance of the Dompdf class
    //     $dompdf = new Dompdf();
    //     $totalRoll = 0;
    //     $totalWeight = 0;

    //     // Retrieve invoice data for the specific client
    //     $invoice_data = InvoiceInfo::where('id', $id)->get();
    //     $client_id = $invoice_data->first()->client_id;
    //     $invoice_id = $invoice_data->first()->id;

    //     // Retrieve related invoice products for all invoices
    //     $invoice_products = InvoiceProduct::where('invoice_id', $invoice_id)->get();
    //     foreach ($invoice_products as $product) {
    //         $totalRoll += $product->roll;
    //         $totalWeight += $product->weight;
    //     }

    //     // Retrieve related product data (assuming there's a relationship)
    //     $invoice_product_name = $invoice_products->first()->product_name;
    //     $product_data = ProductInfo::where('product_name', $invoice_product_name)->get();

    //     // Retrieve payment history data based on the first invoice's client_id
    //     $payment_data = PaymentHistory::where('client_id', $client_id)->get();

    //     // Retrieve client data
    //     $client_data = client_info::find($invoice_data->pluck('client_id'));

    //     $amountInWords = $this->convertNumberToWords($invoice_data->first()->after_Tax_Amount);

    //     // Pass the 'duplicate' flag to the view
    //     $html = view('Invoice Format.invoice_pdf', compact('client_data', 'invoice_data', 'invoice_products', 'product_data', 'payment_data', 'totalRoll', 'totalWeight', 'amountInWords', 'duplicate'))->render();

    //     // Load HTML to Dompdf
    //     $dompdf->loadHtml($html);

    //     // Set paper size (A4)
    //     $dompdf->setPaper('A4', 'portrait');

    //     // Render the PDF
    //     $dompdf->render();

    //     // Output the generated PDF with a dynamic name based on invoice ID
    //     return $dompdf->stream('Invoice_No_' . $invoice_id . '.pdf');
    // }

    // public function invoicePDF($id, Request $request)
    // {
    //     // Check if this is a duplicate invoice request (from the query string)
    //     $duplicate = $request->query('duplicate', false); // Default to false if not found

    //     // Create an instance of the Dompdf class
    //     $dompdf = new Dompdf();
    //     $totalRoll = 0;
    //     $totalWeight = 0;

    //     // Retrieve invoice data for the specific client
    //     $invoice_data = InvoiceInfo::where('id', $id)->get();
    //     $client_id = $invoice_data->first()->client_id;
    //     $invoice_id = $invoice_data->first()->id;

    //     // Retrieve related invoice products for all invoices
    //     $invoice_products = InvoiceProduct::where('invoice_id', $invoice_id)->get();
    //     foreach ($invoice_products as $product) {
    //         $totalRoll += $product->roll;
    //         $totalWeight += $product->weight;
    //     }

    //     // Retrieve related product data (assuming there's a relationship)
    //     $invoice_product_name = $invoice_products->first()->product_name;
    //     $product_data = ProductInfo::where('product_name', $invoice_product_name)->get();

    //     // Retrieve payment history data based on the first invoice's client_id
    //     $payment_data = PaymentHistory::where('client_id', $client_id)->get();

    //     // Retrieve client data
    //     $client = client_info::find($client_id);

    //     // Logic to determine applicable GST
    //     $gstType = $this->determineGstType($client->client_city); // Assuming client_city is a property
    //     $amountInWords = $this->convertNumberToWords($invoice_data->first()->after_Tax_Amount);

    //     // Pass the 'duplicate' flag to the view along with the GST type
    //     $html = view('Invoice Format.invoice_pdf', compact(
    //         'client',
    //         'invoice_data',
    //         'invoice_products',
    //         'product_data',
    //         'payment_data',
    //         'totalRoll',
    //         'totalWeight',
    //         'amountInWords',
    //         'duplicate',
    //         'gstType' // Pass GST type to the view
    //     ))->render();

    //     // Load HTML to Dompdf
    //     $dompdf->loadHtml($html);

    //     // Set paper size (A4)
    //     $dompdf->setPaper('A4', 'portrait');

    //     // Render the PDF
    //     $dompdf->render();

    //     // Set the dynamic file name based on whether it's a duplicate
    //     $fileName = $duplicate ? 'Duplicate_Invoice_No_' . $invoice_id . '.pdf' : 'Invoice_No_' . $invoice_id . '.pdf';

    //     // Output the generated PDF with the dynamic name
    //     return $dompdf->stream($fileName);
    // }

    public function invoicePDF($id, Request $request)
{
    // Check if this is a duplicate invoice request (from the query string)
    $duplicate = $request->query('duplicate', false); // Default to false if not found

    // Create an instance of the Dompdf class
    $dompdf = new Dompdf();
    $totalRoll = 0;
    $totalWeight = 0;

    // Retrieve invoice data for the specific client
    $invoice_data = InvoiceInfo::where('id', $id)->get();

    if ($invoice_data->isEmpty()) {
        return response()->json(['error' => 'Invoice not found'], 404);
    }

    $client_id = $invoice_data->first()->client_id;
    $invoice_id = $invoice_data->first()->id;
    $invoice_no = $invoice_data->first()->invoice_no ?? 'NA';
    $gst_invoice_no = $invoice_data->first()->gst_invoice_no ?? 'NA';

    // Retrieve related invoice products for all invoices
    $invoice_products = InvoiceProduct::where('invoice_id', $invoice_id)->get();
    foreach ($invoice_products as $product) {
        $totalRoll += $product->roll;
        $totalWeight += $product->weight;
    }

    // Retrieve payment history data based on the first invoice's client_id
    $payment_data = PaymentHistory::where('client_id', $client_id)->get();

    // Retrieve client data
    $client = client_info::find($client_id);

    // Determine whether this is a "without tax" invoice
    $isWithoutTax = $request->is('invoice_without_tax/*'); // Check if the route matches without tax

    // Logic to determine applicable GST
    $gstType = $isWithoutTax ? null : $this->determineGstType($client->client_city); // Determine GST only if not without tax
    if(!$isWithoutTax){
        $amountInWords = $this->convertNumberToWords($invoice_data->first()->after_Tax_Amount);
    }else{
        $amountInWords = $this->convertNumberToWords($invoice_data->first()->before_Tax_Amount);
    }
    // Pass the 'duplicate' flag and the GST type to the view
    $html = view('Invoice Format.invoice_pdf', compact(
        'client',
        'invoice_data',
        'invoice_products',
        'payment_data',
        'totalRoll',
        'totalWeight',
        'amountInWords',
        'duplicate',
        'gstType', // Pass GST type to the view, or null if without tax
        'isWithoutTax' // Pass a flag indicating if it's a without tax invoice
    ))->render();

    // Load HTML to Dompdf
    $dompdf->loadHtml($html);

    // Set paper size (A4)
    $dompdf->setPaper('A4', 'portrait');

    // Render the PDF
    $dompdf->render();

    // Set the dynamic file name based on whether it's a duplicate or a without tax invoice
    if ($isWithoutTax) {
    $fileName = $duplicate 
            ? 'Duplicate_Without_Tax_Invoice_No_' . $invoice_no . '.pdf' 
            : 'Without_Tax_Invoice_No_' . $invoice_no . '.pdf';
    } else {
        $fileName = $duplicate 
            ? 'Duplicate_Invoice_No_' . $gst_invoice_no . '.pdf' 
            : 'Invoice_No_' . $gst_invoice_no . '.pdf';
    }
        
        return $dompdf->stream($fileName);
    }


    // Function to determine GST type based on city
    private function determineGstType($clientCity)
    {
        $city = strtolower($clientCity);
        if (strpos($city, 'ahmedabad') !== false) {
            return 'CGST/SGST'; // Within the same state
        }
        return 'IGST'; // Inter-state
    }


    //   private function convertNumberToWords($number)
    // {
    //      $formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);
    //     return ucfirst($formatter->format($number));
    // }
    private function convertNumberToWords($number)
{
    // Ensure intl extension is available
    if (!class_exists('NumberFormatter')) {
        throw new \Exception("PHP intl extension not installed. Please enable 'intl' in php.ini");
    }

    // If float → round to nearest integer (you can adjust decimals)
    $number = round($number);

    $formatter = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);
    return ucfirst($formatter->format($number));
}

public function dehliveryChallanInvoice($id)
{
    // Fetch the invoice with relations
    $invoice_data = InvoiceInfo::with(['client', 'products'])->findOrFail($id);

    // Calculate totals
    $totalRoll = $invoice_data->products->sum('roll');
    $totalWeight = $invoice_data->products->sum('weight');

    // Decide challan number (GST or Normal)
    $challanNo = $invoice_data->gst_invoice_no ?? $invoice_data->invoice_no;

    // Load PDF
    $pdf = PDF::loadView('Invoice Format.delivery_challan', [
        'invoice_data' => $invoice_data,
        'invoice_products' => $invoice_data->products,
        'totalRoll' => $totalRoll,
        'totalWeight' => $totalWeight,
    ]);

    // Return PDF with correct filename
    return $pdf->download('delivery_challan_' . $challanNo . '.pdf');
}


}
