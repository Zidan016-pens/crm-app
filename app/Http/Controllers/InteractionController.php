<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Interaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class InteractionController extends Controller
{
    public function index(Request $request)
    {
        $category = Category::all();
        $interactions = QueryBuilder::for(Interaction::with(['customer', 'category']))
        ->allowedFilters([
            AllowedFilter::exact('is_followup'),
            AllowedFilter::callback('search', function ($query, $value) {
                $query->where(function ($query) use ($value) {
                    $query->where('subject', 'like', "%{$value}%")
                        ->orWhereHas('customer', function ($q) use ($value){
                            $q->where('name', 'like', '%' . $value . '%');
                        });
                });
            }),

            AllowedFilter::callback('category_name', function ($query, $value) {
                $query->whereHas('category', function ($q) use ($value) {
                    $q->where('name', 'like', '%' . $value . '%');
                });
            }),

            AllowedFilter::callback('interaction_date_between', function ($query, $value) {
                if (!is_array($value) || count($value) !== 2) return;

                [$start, $end] = $value;

                if ($start && $end) {
                    $query->whereBetween('interaction_date', [$start, $end]);
                } elseif ($start) {
                    $query->where('interaction_date', '>=', $start);
                } elseif ($end) {
                    $query->where('interaction_date', '<=', $end);
                }
            }),
        ])
        ->allowedSorts(['created_at'])
        ->orderBy(
            $request->get('sort', 'created_at'),
            $request->get('direction', 'desc')
        )
        ->paginate(10)
        ->withQueryString();

        return Inertia::render('interactions/index', [
            'interactions' => $interactions,
            'categories'=> $category
        ]);
    }

    public function create()
    {
        $customers = Customer::all() ?? [];
        $categoryies = Category::all() ?? [];
        return Inertia::render('interactions/create', [
            'customers' => $customers,
            'categories' => $categoryies,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'customer_id' => 'required|exists:customers,id',
            'subject' => 'required|string|max:255',
            'notes' => 'nullable|array',
            'interaction_date' => 'required|date',
            'is_followup' => 'nullable|boolean',
            'pdf_path' => 'nullable|string',
            'pdf_file' => 'nullable|file|mimes:pdf|min:100|max:500',
        ]);

        if ($request->hasFile('pdf_file')) {
            $storedPath = $request->file('pdf_file')->store('interactions', 'public');
            $data['pdf_path'] = $storedPath;
        }

        Interaction::create([
            'customer_id' => $data['customer_id'],
            'category_id' => $data['category_id'] ?? null,
            'subject' => $data['subject'],
            'notes' => $data['notes'] ?? null,
            'interaction_date' => $data['interaction_date'],
            'is_followup' => $data['is_followup'] ?? null,
            'pdf_path' => $data['pdf_path'] ?? null,
        ]);

        return redirect()->route('interactions.index')->with('success', 'Interaction created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categories = Category::all();
        $customers = Customer::all();
        $interactions = Interaction::with('customer', 'category', 'audits.user')->findOrFail($id);
        return Inertia::render('interactions/edit', [
            'interaction' => $interactions,
            'customers' => $customers,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $interaction = Interaction::findOrFail($id);

        $rules = [
            'category_id' => 'nullable|exists:categories,id',
            'customer_id' => 'required|exists:customers,id',
            'subject' => 'required|string|max:255',
            'notes' => 'nullable|array',
            'interaction_date' => 'required|date',
            'is_followup' => 'nullable|boolean',
            'pdf_path' => 'nullable|string', // untuk case ketika ingin menghapus file
            'pdf_file' => 'nullable|file|mimes:pdf|min:100|max:500', // untuk file baru
        ];

        $validated = Validator::make($request->all(), $rules)->validate();

        if ($request->hasFile('pdf_file')) {
            if ($interaction->pdf_path && Storage::disk('public')->exists($interaction->pdf_path)) {
                Storage::disk('public')->delete($interaction->pdf_path);
            }

            $storedPath = $request->file('pdf_file')->store('interactions', 'public');
            $validated['pdf_path'] = $storedPath;

        } elseif (empty($validated['pdf_path'])) {
            if ($interaction->pdf_path && Storage::disk('public')->exists($interaction->pdf_path)) {
                Storage::disk('public')->delete($interaction->pdf_path);
            }

            $validated['pdf_path'] = null;

        } else {
            $validated['pdf_path'] = $interaction->pdf_path;
        }

        $interaction->update([
            'customer_id'      => $validated['customer_id'],
            'category_id'      => $validated['category_id'] ?? null,
            'subject'          => $validated['subject'],
            'notes'            => $validated['notes'] ?? null,
            'interaction_date' => $validated['interaction_date'],
            'is_followup'      => $validated['is_followup'] ?? false,
            'pdf_path'         => $validated['pdf_path'],
        ]);

        return redirect()->route('interactions.index')->with('success', 'Interaction updated successfully.');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $interaction = Interaction::findOrFail($id);
        $interaction->delete();

        return redirect()->route('interactions.index')->with('success', 'Interaction deleted successfully.');
    }
}
