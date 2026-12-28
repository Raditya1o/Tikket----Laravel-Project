<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\tiket;
use App\Models\categories;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tiket = tiket::all();
        $categories = categories::all();
        return view('Tikket', compact('tiket', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'category_id' => 'required|integer',
            'event_date' => 'required|date',
            'quantity' => 'required|integer|min:1'
            ]);        
            
        $category = categories::findOrFail($validated['category_id']);
    
        tiket::create(array_merge($validated, [
        'unit_price' => $category->price,
        'total_price' => $category->price * $validated['quantity'],
    ]));

    
        return redirect()->route('tiket.index') -> with('success', 'Tiket berhasil dipesan!');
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
        $tiket = tiket::all();
        $tiketDetail = tiket::findOrFail($id);
        $categories = categories::all();
        return view('Tikket', compact('tiket', 'categories', 'tiketDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'category_id' => 'required|integer',
            'event_date' => 'required|date',
            'quantity' => 'required|integer|min:1'
            ]);        
            
        $category = categories::findOrFail($validated['category_id']);
    
        tiket::create(array_merge($validated, [
        'unit_price' => $category->price,
        'total_price' => $category->price * $validated['quantity'],
    ]));

        tiket::where('id', $id)->update($validated);
        return redirect()->route('tiket.index') -> with('success', 'Tiket berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tiketDetail = tiket::findOrFail($id);
        $tiketDetail->delete();
        return redirect()->route('tiket.index')->with('success', 'Tiket berhasil dihapus!');
    }
}
