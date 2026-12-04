<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ClientController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        // $clients = Client::active()->latest()->paginate(10);
        $this->authorize('viewAny', Client::class);
        $clients = Client::query()
            ->when($request->boolean('active'), fn($q) => $q->active())
            ->when($request->status === 'inactive', fn($q) => $q->inactive())
            ->latest()
            ->paginate(10)
            ->withQueryString();
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        $this->authorize('create', Client::class);
        return view('clients.create');
    }

    public function store(ClientRequest $request)
    {
        $this->authorize('create', Client::class);
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        Client::create($data);

        return redirect()->route('clients.index')->with('success', 'Client created successfully.');
    }

    public function show(Client $client)
    {
        $this->authorize('view', $client);
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        $this->authorize('update', $client);
        return view('clients.edit', compact('client'));
    }

    public function update(ClientRequest $request, Client $client)
    {
        $this->authorize('update', $client);
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $client->update($data);

        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        $this->authorize('delete', $client);
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    }
}
