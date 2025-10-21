<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $quotes = Quote::all();
        return response()->json($quotes,200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'medico' =>  'required|string',         
            'name_paciente' => 'required|string',
            'descripcion' =>  'required|string',
            'fecha' =>  'required|date',
            'hora' =>  'required|date_format:H:i',
        ]);

        $quote = Quote::create($request->all());

        return response()->json([
            'message' => 'cita creada correctamente',
            'data' => $quote 
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Quote $quote)
    {
        return response()->json($quote, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quote $quote)
    {
        $request->validate([
            'medico' =>  'string',         
            'name_paciente' => 'string',
            'descripcion' =>  'string',
            'fecha' =>  'date',
            'hora' =>  'date_format:H:i'
        ]);

        $quote->update($request->all());

        return response()->json([
            'message' => 'cita actualizada correctamente',
            'data' => $quote 
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quote $quote)
    {
        $quote->delete();

        return response()->json(
            ['message' => 'Cita eliminada correctamente'], 200);
    }
}
