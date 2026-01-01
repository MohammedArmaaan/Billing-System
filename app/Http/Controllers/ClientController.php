<?php

namespace App\Http\Controllers;

use App\Models\citie;
use App\Models\client_info;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function createClient()
    {
        $cities = Citie::pluck('city_name', 'city_id');
        $states = Citie::pluck('city_state', 'city_id');

        return view('Client.add_client', compact('cities', 'states'));
    }

    public function saveClient(Request $request)
    {


         // Validate the incoming request data
         $request->validate([
            // 'client_name' => 'required|string|max:255',
            'client_address' => 'required|string|max:255',
            'city_name' => 'required|string|max:255', // Corrected name
            'city_state' => 'required|string|max:255', // Corrected name
            'client_gstNo' => 'required|string|max:25',
            // 'client_phoneNumber' => 'required|string|max:15',
            'client_firmName' => 'required|string|max:255',
        ]);

        // Create a new instance of the Client_Info model and fill it with validated data
        $client = new client_info();
        // $client->client_name = $request->input('client_name');
        $client->client_address = $request->input('client_address');
        $client->client_city = $request->input('city_name'); // Corrected name
        $client->client_state = $request->input('city_state'); // Corrected name
        $client->client_gstNo = $request->input('client_gstNo');
        // $client->client_phoneNumber = $request->input('client_phoneNumber');
        $client->client_firmName = $request->input('client_firmName');

        // Save the data to the database
        $client->save();

        // Redirect the user with a success message
        return redirect()->route('clientList')->with('success', 'Client saved successfully!');
    }

    public function clientList()
    {
        $clients = client_info::orderBy('id', 'desc')->get();
    
        return view('Client.list_client', compact('clients'));
    }

    public function editClient(Request $request, $id)
    {
        $client = client_info::find($id);
        $cities = citie::pluck('city_name', 'city_id');
        $states = Citie::pluck('city_state', 'city_id');
        return view('Client.edit_client', compact('client', 'cities', 'states'));
    }

    public function updateClient(Request $request, $id)
    {
        $request->validate([
            // 'client_name' => 'required|string|max:255',
            'client_address' => 'required|string|max:255',
            'city_name' => 'required|string|max:255', // Update to use 'city_name' from the form
            'city_state' => 'required|string|max:255', // Update to use 'city_state' from the form
            'client_gstNo' => 'required|string|max:25',
            // 'client_phoneNumber' => 'required|string|max:15',
            'client_firmName' => 'required|string|max:255',
        ]);

        $client = client_info::find($id);
        // $client->client_name = $request->input('client_name');
        $client->client_address = $request->input('client_address');
        $client->client_city = $request->input('city_name'); // Update to use 'city_name' from the form
        $client->client_state = $request->input('city_state'); // Update to use 'city_state' from the form
        $client->client_gstNo = $request->input('client_gstNo');
        // $client->client_phoneNumber = $request->input('client_phoneNumber');
        $client->client_firmName = $request->input('client_firmName');
        $client->save();

        return redirect()->route('clientList')->with('success', 'Client updated successfully!');
    }

    public function deleteClient($id)
    {
        $client = client_info::find($id);
        $client->delete();
        return redirect()->route('clientList')->with('success', 'Client deleted successfully!');
    }

    public function getState($cityName)
    {
        // Retrieve the state based on the provided city name
        $state = Citie::where('city_name', $cityName)->value('city_state');

        // Return the state as a JSON response
        return response()->json(['state' => $state]);
    }
    
    public function searchCity(Request $request)
    {
        $query = $request->get('query');
    
        // Fetch cities matching query
        $cities = Citie::where('city_name', 'LIKE', "%{$query}%")
                        ->limit(10)
                        ->get(['city_name', 'city_state']);
    
        return response()->json($cities);
    }
    
    public function searchClient(Request $request)
    {
        $query = $request->get('query');
    
        $clients = \App\Models\ClientInfo::where('client_firmName', 'LIKE', "%{$query}%")
            ->limit(10)
            ->get(['id', 'client_firmName', 'client_city', 'client_state']);
    
        return response()->json($clients);
    }
    
    public function searchFirmName(Request $request)
    {
        try {
            $search = $request->get('query', '');
    
            $clients = client_info::where('client_firmName', 'like', "%{$search}%")
                ->select('id', 'client_firmName', 'client_city','client_state')
                ->take(10)
                ->get();
    
            return response()->json($clients);
    
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    
}
