<?php

namespace App\Http\Controllers;

use App\Models\client_info;
use App\Models\InvoiceInfo;
use App\Models\PaymentHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentHistoryController extends Controller
{
    public function createPayment()
    {
        $invoice_data = InvoiceInfo::all();
        $client_data = client_info::all();
        return view('Payment.add_payment', compact('invoice_data', 'client_data'));
    }

    public function searchClients(Request $request)
    {
        $search = $request->get('term', '');

        $clients = client_info::where('client_firmName', 'LIKE', "%{$search}%")
            ->limit(10)
            ->get();

        return response()->json($clients);
    }


    public function savePayment(Request $request)
    {
        // dd($request->all());
        $validatedData = $request->validate([

            'payment_date_time' => 'required|date',
            'payment_mode' => 'required|string',
            'payment_mode_description' => 'nullable|string',
            'pay_amount' => 'required|numeric',
        ]);

        // dd($request['client_id']);
        // Fetch the last payment record for the client
        $lastPayment = PaymentHistory::where('client_id', $request['client_id'])
            ->orderBy('id', 'desc')
            ->first();

        // Calculate remaining_total_amount
        $remainingTotalAmount = $lastPayment ? $lastPayment->remaining_total_amount - $validatedData['pay_amount'] : 0;

        // Calculate total_payment_amount
        $totalPaymentAmount = $lastPayment ? $lastPayment->total_payment_amount + $validatedData['pay_amount'] : $validatedData['pay_amount'];

        // Create new payment record
        $payment = new PaymentHistory();
        $payment->client_id = $request['client_id'];
        $payment->payment_date_time = $validatedData['payment_date_time'];
        $payment->payment_mode = $validatedData['payment_mode'];
        $payment->payment_mode_description = $validatedData['payment_mode_description'];
        $payment->pay_amount = $validatedData['pay_amount'];
        $payment->remaining_total_amount = $remainingTotalAmount;
        $payment->total_payment_amount = $totalPaymentAmount;
        $payment->description = "Rs " . $validatedData['pay_amount'] . " Amount recieved.";
        $payment->save();

        return redirect()->route('paymentList')->with('success', 'Payment added successfully');
    }

    public function paymentList()
    {

        $subquery = PaymentHistory::select('client_id', DB::raw('MAX(id) as latest_id'))
            ->groupBy('client_id');

        $payment_data = PaymentHistory::joinSub($subquery, 'latest_payments', function ($join) {
            $join->on('payment_histories.id', '=', 'latest_payments.latest_id');
        })
            ->join('client_infos', 'payment_histories.client_id', '=', 'client_infos.id')
            ->select('payment_histories.*', 'client_infos.client_firmName')
            ->orderBy('payment_histories.id', 'desc')
            ->get();

        // Uncomment the following line to debug and inspect the fetched data
        //dd($payment_data);

        return view('Payment.payment_list', compact('payment_data'));
    }

    public function paymentDetails($id)
    {
        // Find the payment history by its ID
        $payment_data = PaymentHistory::findOrFail($id);

        // Retrieve client information using the client_id from payment history
        $client_info = client_info::where('id', $payment_data->client_id)->first();

        // Retrieve all payment records for this client where payment_mode is not null
        $client_payments = PaymentHistory::where('client_id', $payment_data->client_id)
            //  ->whereNotNull('payment_mode')
            ->get();

        return view('Payment.payment_details', compact('payment_data', 'client_info', 'client_payments'));
    }

    public function getClientRemainingAmount($clientId)
    {
        $lastPayment = PaymentHistory::where('client_id', $clientId)
            ->orderBy('id', 'desc')
            ->first();

        $remainingTotalAmount = $lastPayment ? $lastPayment->remaining_total_amount : 0;

        return response()->json(['remaining_total_amount' => $remainingTotalAmount]);
    }
}
