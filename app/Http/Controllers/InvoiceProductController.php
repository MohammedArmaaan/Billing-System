<?php

namespace App\Http\Controllers;

use App\Models\InvoiceProduct;
use Illuminate\Http\Request;

class InvoiceProductController extends Controller
{
    public function createInvoiceProduct() {
        return view('Invoice.add_invoice');
    }

    public function saveInvoiceProduct(Request $request, $id) {

        $validate_data = $request->validate([
            'product_name' => 'required',
            'roll' => 'required',
            'weight' => 'required',
            'price' => 'required',
        ]);

        $invoiceProduct = new InvoiceProduct();
        $invoiceProduct->product_name = $request->product_name;
        $invoiceProduct->roll = $request->roll;
        $invoiceProduct->weight = $request->weight;
        $invoiceProduct->price = $request->price;
        $invoiceProduct->total_amount = $request->total_amount;
        $invoiceProduct->save();

    }

    public function getInvoiceProductById($id) {
        $invoiceProduct = InvoiceProduct::find($id);
        return view('Invoice.add_invoice', compact('invoiceProduct'));
    }
}
