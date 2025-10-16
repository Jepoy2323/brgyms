<?php

namespace App\Http\Controllers;

use App\Models\Baranggay;
use Illuminate\Http\Request;

class BaranggayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $baranggays = Baranggay::all();
        return view('baranggays.index', compact('baranggays'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('baranggays.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'captain_name' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string|max:255',
            'population' => 'nullable|integer|min:0',
            'area' => 'nullable|numeric|min:0',
        ]);

        Baranggay::create($request->all());

        return redirect()->route('baranggays.index')->with('success', 'Baranggay created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $baranggay = Baranggay::findOrFail($id);
        return view('baranggays.show', compact('baranggay'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $baranggay = Baranggay::findOrFail($id);
        return view('baranggays.edit', compact('baranggay'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'captain_name' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string|max:255',
            'population' => 'nullable|integer|min:0',
            'area' => 'nullable|numeric|min:0',
        ]);

        $baranggay = Baranggay::findOrFail($id);
        $baranggay->update($request->all());

        return redirect()->route('baranggays.index')->with('success', 'Baranggay updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $baranggay = Baranggay::findOrFail($id);
        $baranggay->delete();

        return redirect()->route('baranggays.index')->with('success', 'Baranggay deleted successfully.');
    }
}
