<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::with('user', 'address')->paginate(10);
        return view('clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request)
    {
        try{
            DB::transaction(function () use ($request) {
                $user = User::create([
                    'email' => $request->email,
                    'name' => $request->name,
                    'password' => Hash::make('password'),
                ]);

                $user->client()->create([
                    'address_id' => $request->address_id,
                ]);

                Log::info('Client created successfully', ['user' => $user->client->toArray()]);
            });

            return redirect()->route('clients.index')->with('success', 'Client created successfully');

        }catch(\Exception $e){
            Log::error('Client creation failed', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    // public function show(Client $client)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, Client $client)
    {
        try{
            DB::transaction(function () use ($request, $client) {
                $client->user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                ]);
                $client->update([
                    'address_id' => $request->address_id,
                ]);
                Log::info('Client updated successfully', ['client' => $client->toArray()]);
            });

            return redirect()->route('clients.index')->with('success', 'Client updated successfully');

        }catch(\Exception $e){
            Log::error('Client update failed', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        //
    }
}
