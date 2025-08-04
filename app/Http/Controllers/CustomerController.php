<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Concerns\InteractsWithInput;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Laravel\Pail\ValueObjects\Origin\Console;
use Spatie\LaravelRay\Ray;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       $customers = QueryBuilder::for(Customer::with('interactions'))
        ->allowedFilters([
            AllowedFilter::callback('search', function ($query, $value) {
                $query->where(function ($query) use ($value) {
                    $query->where('name', 'like', "%{$value}%")
                        ->orWhere('email', 'like', "%{$value}%");
                });
            }),
            AllowedFilter::exact('is_active'),
        ])
        ->orderBy(
            $request->get('sort', 'created_at'),
            $request->get('direction', 'desc')
        )
        ->paginate(10)
        ->withQueryString();

        return Inertia::render('customers/index', ['customers'=> $customers]);
    }


    public function create()
    {
        return Inertia::render('customers/create', []);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'extra_info' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        Customer::create([
            'name' => $data['name'],
            'number' => $data['number'] ?? null,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'company' => $data['company'] ?? null,
            'extra_info' => $data['extra_info'] ?? [],
            'is_active' => $data['is_active'] ?? true,
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $customer = Customer::with('audits.user')->findOrFail($id);
        return Inertia::render('customers/edit', ['customer' => $customer]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'extra_info' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update([
            'name' => $data['name'],
            'number' => $data['number'] ?? null,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'company' => $data['company'] ?? null,
            'extra_info' => $data['extra_info'] ?? [],
            'is_active' => $data['is_active'] ?? true,
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}
